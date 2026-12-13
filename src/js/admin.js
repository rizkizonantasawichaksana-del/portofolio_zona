const adminTokenKey = "admin_token";
const adminPage = document.body.dataset.adminPage;

function setStatus(element, message, isError = false) {
  if (!element) return;
  element.textContent = message;
  element.classList.toggle("is-error", isError);
  element.classList.toggle("is-success", Boolean(message) && !isError);
}

async function readJson(response) {
  const contentType = response.headers.get("content-type") || "";
  if (!contentType.includes("application/json")) {
    if (response.ok) throw new Error("Respons server tidak dapat dibaca.");
    return {};
  }
  return response.json();
}

if (adminPage === "login") {
  const form = document.querySelector("#admin-login-form");
  const status = document.querySelector("#login-status");

  form?.addEventListener("submit", async (event) => {
    event.preventDefault();
    const data = new FormData(form);
    setStatus(status, "Memeriksa akun...");

    try {
      const response = await fetch(form.dataset.loginEndpoint, {
        method: "POST",
        headers: {
          Accept: "application/json",
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({
          email: data.get("email"),
          password: data.get("password"),
        }),
      });
      const payload = await readJson(response);
      if (!response.ok) {
        throw new Error(payload.errors?.email?.[0] || payload.message || "Login gagal.");
      }

      localStorage.setItem(adminTokenKey, payload.token);
      window.location.assign(form.dataset.dashboardUrl);
    } catch (error) {
      setStatus(status, error instanceof Error ? error.message : "Login gagal.", true);
    }
  });
} else if (adminPage === "dashboard") {
  let token = null;
  try {
    token = localStorage.getItem(adminTokenKey);
  } catch (error) {
    setStatus(document.querySelector("#dashboard-status"), "Penyimpanan sesi browser tidak tersedia.", true);
  }

  if (!token) {
    setStatus(document.querySelector("#dashboard-status"), "Sesi admin tidak tersedia. Silakan masuk kembali.", true);
  } else {
    const dashboardStatus = document.querySelector("#dashboard-status");
    const loginUrl = document.body.dataset.loginUrl;

    async function api(url, options = {}) {
      const headers = new Headers(options.headers || {});
      headers.set("Accept", "application/json");
      headers.set("Authorization", `Bearer ${token}`);

      const response = await fetch(url, { ...options, headers });
      const payload = await readJson(response);

      if (response.status === 401) {
        localStorage.removeItem(adminTokenKey);
        window.location.replace(loginUrl);
        throw new Error("Sesi berakhir. Silakan masuk kembali.");
      }
      if (!response.ok) {
        const validationMessage = Object.values(payload.errors || {}).flat()[0];
        throw new Error(validationMessage || payload.message || "Permintaan gagal.");
      }

      return payload;
    }

    function listMessage(container, message) {
      const paragraph = document.createElement("p");
      paragraph.className = "admin-empty";
      paragraph.textContent = message;
      container.replaceChildren(paragraph);
    }

    function confirmDeletion(record, kind) {
      const dialog = document.querySelector("#delete-confirmation-modal");
      const message = document.querySelector("#delete-confirmation-message");
      const name = record.title || record.name || "data ini";
      message.textContent = kind === "project"
        ? `Pindahkan "${name}" ke arsip? Proyek masih dapat dipulihkan.`
        : `Hapus "${name}" secara permanen? Tindakan ini tidak dapat dibatalkan.`;
      dialog.returnValue = "";
      dialog.showModal();
      return new Promise((resolve) => {
        dialog.addEventListener("close", () => resolve(dialog.returnValue === "confirm"), { once: true });
      });
    }

    function createRecordActions(form, endpoint, record, kind = null) {
      const actions = document.createElement("div");
      actions.className = "admin-record-actions";

      const edit = document.createElement("button");
      edit.type = "button";
      edit.className = "admin-button admin-button-secondary";
      edit.textContent = "Edit";
      edit.addEventListener("click", () => {
        form.reset();
        form.elements.namedItem("id").value = String(record.id);
        for (const [name, value] of Object.entries(record)) {
          const field = form.elements.namedItem(name);
          if (!field || name === "id" || name.endsWith("_path")) continue;
          if (field.type === "checkbox") {
            field.checked = Boolean(value);
          } else if (field instanceof HTMLSelectElement && field.multiple) {
            const selectedValues = new Set((value || []).map((item) => String(item.id ?? item)));
            Array.from(field.options).forEach((option) => {
              option.selected = selectedValues.has(option.value);
            });
          } else if (field.type !== "file") {
            field.value = value ?? "";
          }
        }
        const projectSkills = form.elements.namedItem("skills[]");
        if (projectSkills instanceof HTMLSelectElement) {
          const selectedValues = new Set((record.skills || []).map((skill) => String(skill.id ?? skill)));
          Array.from(projectSkills.options).forEach((option) => {
            option.selected = selectedValues.has(option.value);
          });
        }
        if (form.elements.namedItem("project_url")) {
          form.elements.namedItem("project_url").value = record.project_url || "";
        }
        if (form.elements.namedItem("credential_url")) {
          form.elements.namedItem("credential_url").value = record.credential_url || "";
        }
        form.elements.namedItem("thumbnail_url")?.dispatchEvent(new Event("input", { bubbles: true }));
        const dialog = form.closest("dialog");
        if (dialog) {
          const title = dialog.querySelector("h2");
          if (title) title.textContent = form.id === "project-form" ? `Edit proyek: ${record.title}` : `Edit keahlian: ${record.name}`;
          dialog.showModal();
        } else {
          form.scrollIntoView({ behavior: "smooth", block: "start" });
        }
      });

      const remove = document.createElement("button");
      remove.type = "button";
      remove.className = "admin-button admin-button-danger";
      remove.textContent = "Hapus";
      remove.addEventListener("click", async () => {
        if (!await confirmDeletion(record, kind)) return;
        try {
          await api(`${endpoint}/${record.id}`, { method: "DELETE" });
          setStatus(dashboardStatus, kind === "project" ? "Proyek dipindahkan ke arsip." : "Data berhasil dihapus.");
          await refreshLists();
        } catch (error) {
          setStatus(dashboardStatus, error instanceof Error ? error.message : "Data gagal dihapus.", true);
        }
      });

      actions.append(edit, remove);
      return actions;
    }

    function renderRecords(container, form, endpoint, records, kind) {
      if (records.length === 0) {
        listMessage(container, "Belum ada data. Tambahkan melalui tombol di atas.");
        return;
      }

      const tableWrap = document.createElement("div");
      tableWrap.className = "admin-table-wrap";
      const table = document.createElement("table");
      table.className = "admin-table";
      const heading = document.createElement("thead");
      heading.innerHTML = kind === "project"
        ? "<tr><th>Proyek</th><th>Kategori</th><th>Tahun</th><th>Status</th><th>Aksi</th></tr>"
        : "<tr><th>Sertifikat</th><th>Penerbit</th><th>Tanggal terbit</th><th>Status</th><th>Aksi</th></tr>";
      const body = document.createElement("tbody");

      records.forEach((record) => {
        const row = document.createElement("tr");
        const title = document.createElement("td");
        title.textContent = record.title;
        const detail = document.createElement("td");
        detail.textContent = kind === "project" ? record.category : record.issuer;
        const date = document.createElement("td");
        date.textContent = kind === "project" ? (record.year || "—") : (record.issued_at || "—");
        const statusCell = document.createElement("td");
        const badge = document.createElement("span");
        badge.className = `admin-status-badge${record.published ? " is-active" : ""}`;
        badge.textContent = record.published ? "Tayang" : "Draft";
        statusCell.append(badge);
        const actionCell = document.createElement("td");
        actionCell.append(createRecordActions(form, endpoint, record, kind));
        row.append(title, detail, date, statusCell, actionCell);
        body.append(row);
      });

      table.append(heading, body);
      tableWrap.append(table);
      container.replaceChildren(tableWrap);
    }

    function renderSkills(container, form, endpoint, skills) {
      if (skills.length === 0) {
        listMessage(container, "Belum ada keahlian. Tambahkan melalui tombol di atas.");
        return;
      }

      const tableWrap = document.createElement("div");
      tableWrap.className = "admin-table-wrap";
      const table = document.createElement("table");
      table.className = "admin-table";
      const heading = document.createElement("thead");
      heading.innerHTML = "<tr><th>Keahlian</th><th>Kategori</th><th>Tingkat</th><th>Aksi</th></tr>";
      const body = document.createElement("tbody");
      skills.forEach((skill) => {
        const row = document.createElement("tr");
        const name = document.createElement("td");
        name.textContent = skill.name;
        const category = document.createElement("td");
        category.textContent = skill.category;
        const level = document.createElement("td");
        level.textContent = skill.level;
        const actions = document.createElement("td");
        actions.append(createRecordActions(form, endpoint, skill));
        row.append(name, category, level, actions);
        body.append(row);
      });
      table.append(heading, body);
      tableWrap.append(table);
      container.replaceChildren(tableWrap);
    }

    function renderProjectTrash(container, projects) {
      if (projects.length === 0) {
        listMessage(container, "Arsip proyek kosong.");
        return;
      }

      const list = document.createElement("div");
      list.className = "admin-trash-list";
      projects.forEach((project) => {
        const row = document.createElement("div");
        row.className = "admin-trash-item";
        const title = document.createElement("strong");
        title.textContent = project.title;
        const date = document.createElement("small");
        date.textContent = `Dihapus ${project.deleted_at || ""}`;
        const restore = document.createElement("button");
        restore.type = "button";
        restore.className = "admin-button admin-button-secondary";
        restore.textContent = "Pulihkan";
        restore.addEventListener("click", async () => {
          try {
            await api(`/api/admin/projects/${project.id}/restore`, { method: "POST" });
            setStatus(dashboardStatus, "Proyek berhasil dipulihkan.");
            await refreshLists();
          } catch (error) {
            setStatus(dashboardStatus, error instanceof Error ? error.message : "Proyek gagal dipulihkan.", true);
          }
        });
        row.append(title, date, restore);
        list.append(row);
      });
      container.replaceChildren(list);
    }

    function renderMessages(container, messages) {
      if (messages.length === 0) {
        listMessage(container, "Belum ada pesan masuk.");
        return;
      }

      const cards = messages.map((message) => {
        const card = document.createElement("article");
        card.className = "admin-message-card";
        const heading = document.createElement("div");
        heading.className = "admin-message-heading";
        const sender = document.createElement("div");
        const name = document.createElement("strong");
        name.textContent = message.sender_name;
        const email = document.createElement("a");
        email.href = `mailto:${message.sender_email}`;
        email.textContent = message.sender_email;
        email.className = "ml-3 text-xs text-stone-400 hover:text-amber-300";
        sender.append(name, email);
        const status = document.createElement("span");
        status.className = `admin-status-badge${message.is_read ? "" : " is-active"}`;
        status.textContent = message.is_read ? "Sudah dibaca" : "Baru";
        heading.append(sender, status);
        const subject = document.createElement("strong");
        subject.textContent = message.subject;
        const body = document.createElement("p");
        body.textContent = message.body;
        const footer = document.createElement("div");
        footer.className = "admin-message-heading";
        const date = document.createElement("small");
        date.className = "text-xs text-stone-500";
        date.textContent = message.created_at || "";
        footer.append(date);
        if (!message.is_read) {
          const readButton = document.createElement("button");
          readButton.type = "button";
          readButton.className = "admin-button admin-button-secondary";
          readButton.textContent = "Tandai sudah dibaca";
          readButton.addEventListener("click", async () => {
            try {
              await api(`/api/admin/messages/${message.id}/read`, { method: "PATCH" });
              setStatus(dashboardStatus, "Pesan ditandai sudah dibaca.");
              await refreshLists();
            } catch (error) {
              setStatus(dashboardStatus, error instanceof Error ? error.message : "Status pesan gagal diperbarui.", true);
            }
          });
          footer.append(readButton);
        }
        card.append(heading, subject, body, footer);
        return card;
      });
      container.replaceChildren(...cards);
    }

    async function loadProfilePhoto() {
      const form = document.querySelector("#profile-photo-form");
      const image = document.querySelector("#profile-photo-preview");
      const data = await api(form.dataset.endpoint);
      if (data.url) {
        image.src = data.url;
        image.hidden = false;
      } else {
        image.removeAttribute("src");
        image.hidden = true;
      }
    }

    async function loadProfileDetails() {
      const form = document.querySelector("#profile-form");
      const payload = await api(form.dataset.readEndpoint);
      for (const [name, value] of Object.entries(payload.data || {})) {
        const field = form.elements.namedItem(name);
        if (field && field.type !== "file") field.value = value ?? "";
      }
    }

    async function refreshLists() {
      const projectForm = document.querySelector("#project-form");
      const certificateForm = document.querySelector("#certificate-form");
      const skillForm = document.querySelector("#skill-form");
      const trashContainer = document.querySelector("#project-trash-list");
      const [projects, certificates, skills, messages, trashedProjects] = await Promise.all([
        api(projectForm.dataset.endpoint),
        api(certificateForm.dataset.endpoint),
        api(skillForm.dataset.endpoint),
        api("/api/admin/messages"),
        api(trashContainer.dataset.endpoint),
      ]);
      const projectSkillSelect = projectForm.elements.namedItem("skills[]");
      const selectedSkills = new Set(Array.from(projectSkillSelect.selectedOptions, (option) => option.value));
      projectSkillSelect.replaceChildren(...skills.map((skill) => {
        const option = document.createElement("option");
        option.value = String(skill.id);
        option.textContent = skill.name;
        option.selected = selectedSkills.has(option.value);
        return option;
      }));
      renderRecords(
        document.querySelector("#projects-list"),
        projectForm,
        projectForm.dataset.endpoint,
        projects,
        "project",
      );
      renderProjectTrash(trashContainer, trashedProjects);
      renderRecords(
        document.querySelector("#certificates-list"),
        certificateForm,
        certificateForm.dataset.endpoint,
        certificates,
        "certificate",
      );
      renderSkills(document.querySelector("#skills-list"), skillForm, skillForm.dataset.endpoint, skills);
      renderMessages(document.querySelector("#messages-list"), messages);
    }

    async function saveRecord(form, event) {
      event.preventDefault();
      const formData = new FormData(form);
      const id = formData.get("id");
      formData.delete("id");
      const publishedField = form.elements.namedItem("published");
      if (publishedField) formData.set("published", publishedField.checked ? "1" : "0");

      const imageField = form.elements.namedItem("image");
      if (imageField && imageField.files.length === 0) formData.delete("image");

      const endpoint = id ? `${form.dataset.endpoint}/${id}` : form.dataset.endpoint;
      if (id) formData.set("_method", "PUT");

      try {
        await api(endpoint, { method: "POST", body: formData });
        form.reset();
        form.elements.namedItem("id").value = "";
        form.closest("dialog")?.close();
        const modalTitle = form.closest("dialog")?.querySelector("h2");
        if (modalTitle) modalTitle.textContent = form.id === "project-form" ? "Tambah proyek" : "Tambah keahlian";
        setStatus(dashboardStatus, id ? "Perubahan berhasil disimpan." : "Data berhasil ditambahkan.");
        await refreshLists();
      } catch (error) {
        setStatus(dashboardStatus, error instanceof Error ? error.message : "Data gagal disimpan.", true);
      }
    }

    document.querySelector("#project-form").addEventListener("submit", (event) => {
      saveRecord(event.currentTarget, event);
    });
    document.querySelector("#certificate-form").addEventListener("submit", (event) => {
      saveRecord(event.currentTarget, event);
    });
    document.querySelector("#skill-form").addEventListener("submit", (event) => {
      saveRecord(event.currentTarget, event);
    });
    document.querySelector("#profile-form").addEventListener("submit", async (event) => {
      event.preventDefault();
      const form = event.currentTarget;
      const data = Object.fromEntries(new FormData(form).entries());
      try {
        await api(form.dataset.endpoint, {
          method: "PATCH",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(data),
        });
        setStatus(dashboardStatus, "Profil berhasil diperbarui.");
      } catch (error) {
        setStatus(dashboardStatus, error instanceof Error ? error.message : "Profil gagal diperbarui.", true);
      }
    });

    document.querySelector("#open-project-modal").addEventListener("click", () => {
      const form = document.querySelector("#project-form");
      form.reset();
      form.elements.namedItem("id").value = "";
      document.querySelector("#project-modal-title").textContent = "Tambah proyek";
      document.querySelector("#project-modal").showModal();
    });
    document.querySelector("#open-skill-modal").addEventListener("click", () => {
      const form = document.querySelector("#skill-form");
      form.reset();
      form.elements.namedItem("id").value = "";
      document.querySelector("#skill-modal-title").textContent = "Tambah keahlian";
      document.querySelector("#skill-modal").showModal();
    });
    document.querySelectorAll("[data-close-modal]").forEach((button) => {
      button.addEventListener("click", () => {
        document.getElementById(button.dataset.closeModal)?.close();
      });
    });

    document.querySelectorAll("[data-reset-form]").forEach((button) => {
      button.addEventListener("click", () => {
        const form = document.getElementById(button.dataset.resetForm);
        form?.reset();
        if (form?.elements.namedItem("id")) form.elements.namedItem("id").value = "";
        setStatus(dashboardStatus, "");
      });
    });

    [
      ["project-form", "#project-image-preview"],
      ["certificate-form", "#certificate-image-preview"],
    ].forEach(([formId, previewSelector]) => {
      const form = document.getElementById(formId);
      const imageInput = form.elements.namedItem("image");
      const preview = document.querySelector(previewSelector);
      imageInput.addEventListener("change", () => {
        if (preview.dataset.objectUrl) URL.revokeObjectURL(preview.dataset.objectUrl);
        const file = imageInput.files[0];
        if (!file) {
          const thumbnailUrl = form.elements.namedItem("thumbnail_url")?.value;
          let safeUrl = null;
          try {
            if (thumbnailUrl) safeUrl = new URL(thumbnailUrl, window.location.href);
          } catch {
            safeUrl = null;
          }
          if (safeUrl && ["http:", "https:"].includes(safeUrl.protocol)) {
            preview.src = safeUrl.href;
            preview.hidden = false;
          } else {
            preview.hidden = true;
            preview.removeAttribute("src");
          }
          return;
        }
        const objectUrl = URL.createObjectURL(file);
        preview.dataset.objectUrl = objectUrl;
        preview.src = objectUrl;
        preview.hidden = false;
      });
      form.addEventListener("reset", () => {
        if (preview.dataset.objectUrl) URL.revokeObjectURL(preview.dataset.objectUrl);
        delete preview.dataset.objectUrl;
        preview.removeAttribute("src");
        preview.hidden = true;
      });
      form.elements.namedItem("thumbnail_url")?.addEventListener("input", () => {
        if (imageInput.files.length > 0) return;
        const thumbnailUrl = form.elements.namedItem("thumbnail_url").value;
        try {
          const url = new URL(thumbnailUrl, window.location.href);
          if (!thumbnailUrl || !["http:", "https:"].includes(url.protocol)) {
            preview.hidden = true;
            preview.removeAttribute("src");
            return;
          }
          preview.src = url.href;
          preview.hidden = false;
        } catch {
          preview.hidden = true;
          preview.removeAttribute("src");
        }
      });
    });

    const photoForm = document.querySelector("#profile-photo-form");
    photoForm.addEventListener("submit", async (event) => {
      event.preventDefault();
      try {
        await api(photoForm.dataset.endpoint, { method: "POST", body: new FormData(photoForm) });
        photoForm.reset();
        await loadProfilePhoto();
        setStatus(dashboardStatus, "Foto profil berhasil diperbarui.");
      } catch (error) {
        setStatus(dashboardStatus, error instanceof Error ? error.message : "Foto profil gagal diperbarui.", true);
      }
    });

    document.querySelector("#profile-photo-reset").addEventListener("click", async () => {
      if (!window.confirm("Kembalikan foto profil ke gambar bawaan?")) return;
      try {
        await api(photoForm.dataset.endpoint, { method: "DELETE" });
        await loadProfilePhoto();
        setStatus(dashboardStatus, "Foto profil bawaan akan digunakan kembali.");
      } catch (error) {
        setStatus(dashboardStatus, error instanceof Error ? error.message : "Foto profil gagal direset.", true);
      }
    });

    document.querySelector("#admin-logout").addEventListener("click", async () => {
      try {
        const response = await fetch(document.body.dataset.logoutEndpoint, {
          method: "POST",
          headers: {
            Accept: "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
          },
        });
        const payload = await readJson(response);
        if (!response.ok) throw new Error(payload.message || "Gagal keluar.");
      } catch (error) {
        setStatus(dashboardStatus, error instanceof Error ? error.message : "Gagal keluar.", true);
        return;
      }
      localStorage.removeItem(adminTokenKey);
      window.location.assign(loginUrl);
    });

    Promise.all([refreshLists(), loadProfilePhoto(), loadProfileDetails()]).catch((error) => {
      setStatus(dashboardStatus, error instanceof Error ? error.message : "Data admin gagal dimuat.", true);
    });
  }
}
