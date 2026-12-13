const root = document.documentElement;
const themeToggle = document.querySelector(".theme-toggle");
const themeColor = document.querySelector('meta[name="theme-color"]');
const themeStorageKey = "rizki-zonanta-wicaksana-theme";
const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

try {
  const savedTheme = window.localStorage.getItem(themeStorageKey);
  if (savedTheme === "light" || savedTheme === "dark") {
    root.dataset.theme = savedTheme;
  }
} catch (error) {
  console.error("Preferensi tema tidak dapat dibaca dari penyimpanan browser.", error);
}

function syncThemeControls() {
  const isLight = root.dataset.theme === "light";
  themeToggle?.setAttribute("aria-label", isLight ? "Ganti ke tema gelap" : "Ganti ke tema terang");
  themeColor?.setAttribute("content", isLight ? "#e9e9ee" : "#111116");
}

syncThemeControls();

async function loadPublicCollection(endpoint, render) {
  try {
    const response = await fetch(endpoint, { headers: { Accept: "application/json" } });
    const payload = await response.json();
    if (!response.ok) throw new Error(payload.message || `Permintaan gagal (${response.status}).`);
    render(payload.data ?? payload);
  } catch (error) {
    console.error("Konten portofolio gagal dimuat.", error);
    render(null);
  }
}

function safeExternalUrl(value) {
  if (!value) return null;
  try {
    const url = new URL(value, window.location.href);
    return url.protocol === "http:" || url.protocol === "https:" ? url.href : null;
  } catch {
    return null;
  }
}

function formatPortfolioDate(value, options = { month: "short", year: "numeric" }) {
  if (!value) return "";
  const date = new Date(`${value.slice(0, 10)}T00:00:00Z`);
  if (Number.isNaN(date.getTime())) return "";
  return new Intl.DateTimeFormat("id-ID", { ...options, timeZone: "UTC" }).format(date);
}

function setExternalLink(element, value) {
  const url = safeExternalUrl(value);
  if (!element || !url) return;
  element.href = url;
  element.hidden = false;
  element.target = "_blank";
  element.rel = "noopener noreferrer";
}

async function loadGithubStats(profileUrl) {
  const status = document.querySelector("#github-stats-status");
  const stats = document.querySelector("#github-stats-data");
  if (!status || !stats) return;

  const url = safeExternalUrl(profileUrl);
  if (!url || new URL(url).hostname !== "github.com") {
    status.textContent = "Tautan GitHub belum diatur pada profil.";
    return;
  }
  const username = new URL(url).pathname.split("/").filter(Boolean)[0];
  if (!username) {
    status.textContent = "Tautan GitHub belum memiliki nama pengguna yang valid.";
    return;
  }

  try {
    const response = await fetch(`https://api.github.com/users/${encodeURIComponent(username)}`, {
      headers: { Accept: "application/vnd.github+json" },
    });
    const payload = await response.json();
    if (!response.ok) throw new Error(payload.message || `GitHub merespons ${response.status}.`);
    document.querySelector("#github-repos").textContent = String(payload.public_repos ?? 0);
    document.querySelector("#github-followers").textContent = String(payload.followers ?? 0);
    document.querySelector("#github-joined").textContent = formatPortfolioDate(payload.created_at);
    const avatar = document.querySelector("#github-avatar");
    const githubBio = document.querySelector("#github-bio");
    if (avatar && safeExternalUrl(payload.avatar_url)) {
      avatar.src = payload.avatar_url;
      avatar.alt = `Foto profil GitHub @${payload.login}`;
      avatar.classList.remove("hidden");
    }
    if (githubBio) githubBio.textContent = payload.bio || `Profil GitHub @${payload.login}.`;
    status.textContent = `Statistik publik untuk @${payload.login}.`;
    stats.classList.remove("hidden");
    stats.classList.add("grid");
  } catch (error) {
    console.error("Statistik GitHub gagal dimuat.", error);
    status.textContent = "Statistik GitHub tidak dapat dimuat saat ini.";
  }
}

const profileEndpoint = document.querySelector("#profile-bio")?.dataset.profileEndpoint;
if (profileEndpoint) {
  loadPublicCollection(profileEndpoint, (profile) => {
    if (!profile) return;

    const name = document.querySelector("#hero-title");
    const lanyardName = document.querySelector("#lanyard-name");
    const bio = document.querySelector("#profile-bio");
    const aboutBio = document.querySelector("#about-bio");
    const location = document.querySelector("#profile-location");
    const cv = document.querySelector("#cv-download");
    const email = document.querySelector("#profile-email");
    const contactEmail = document.querySelector("#contact-email");
    if (name && profile.full_name) {
      const nameParts = profile.full_name.trim().split(/\s+/);
      if (nameParts.length > 1) {
        const lastName = nameParts.pop();
        name.replaceChildren(
          document.createTextNode(nameParts.join(" ")),
          document.createElement("br"),
          document.createTextNode(lastName),
        );
      } else {
        name.textContent = profile.full_name;
      }
    }
    if (lanyardName && profile.full_name) lanyardName.textContent = profile.full_name.toLocaleUpperCase("id");
    if (bio && profile.bio) bio.textContent = profile.bio;
    if (aboutBio && profile.bio) aboutBio.textContent = profile.bio;
    if (location && profile.location) location.textContent = profile.location;
    if (email && profile.email) email.href = `mailto:${profile.email}`;
    if (contactEmail && profile.email) {
      contactEmail.href = `mailto:${profile.email}`;
      contactEmail.textContent = profile.email;
    }

    const github = document.querySelector("#profile-github");
    const githubFooter = document.querySelector("#profile-github-footer");
    const linkedin = document.querySelector("#profile-linkedin");
    const instagram = document.querySelector("#profile-instagram");
    setExternalLink(github, profile.github_url);
    setExternalLink(githubFooter, profile.github_url);
    setExternalLink(linkedin, profile.linkedin_url);
    setExternalLink(instagram, profile.instagram_url);
    const footerEmail = document.querySelector("#profile-email-footer");
    if (footerEmail && profile.email) footerEmail.href = `mailto:${profile.email}`;

    const cvUrl = safeExternalUrl(profile.cv_url);
    if (cv && cvUrl) {
      cv.href = cvUrl;
      cv.target = "_blank";
      cv.rel = "noopener noreferrer";
      cv.removeAttribute("download");
      cv.textContent = "Download CV";
    }

    const photoUrl = safeExternalUrl(profile.photo_url);
    if (photoUrl && portraitImage) portraitImage.src = photoUrl;
    loadGithubStats(profile.github_url);
  });
}

const skillsContainer = document.querySelector("#skills-container");
if (skillsContainer) {
  loadPublicCollection(skillsContainer.dataset.endpoint, (skills) => {
    if (!skills) {
      skillsContainer.textContent = "Keahlian belum dapat dimuat. Silakan coba beberapa saat lagi.";
      return;
    }
    if (skills.length === 0) {
      skillsContainer.textContent = "Belum ada keahlian yang ditampilkan.";
      return;
    }

    const categories = ["Frontend", "Backend", "Database", "Tools"];
    const cards = categories.map((category) => {
      const card = document.createElement("section");
      card.className = "rounded-2xl border border-stone-800 bg-stone-900/60 p-5";
      const heading = document.createElement("h3");
      heading.className = "mb-4 font-mono text-xs uppercase tracking-widest text-amber-300";
      heading.textContent = category;
      const list = document.createElement("ul");
      list.className = "space-y-3";
      skills.filter((skill) => skill.category === category).forEach((skill) => {
        const item = document.createElement("li");
        item.className = "flex items-start gap-3";
        const icon = document.createElement("span");
        icon.className = "flex h-7 min-w-7 items-center justify-center rounded-full bg-amber-300/10 px-1 font-mono text-[10px] font-semibold text-amber-300";
        const icons = {
          html5: "<>",
          css3: "#",
          javascript: "JS",
          tailwindcss: "~",
          php: "PHP",
          laravel: "L",
          mysql: "DB",
          git: "⌘",
        };
        icon.textContent = icons[(skill.icon || "").toLowerCase()] || category.slice(0, 2).toUpperCase();
        icon.setAttribute("aria-hidden", "true");
        const content = document.createElement("span");
        content.className = "flex min-w-0 flex-1 items-center justify-between gap-2";
        const name = document.createElement("span");
        name.className = "text-sm font-medium text-white";
        name.textContent = skill.name;
        const level = document.createElement("small");
        level.className = "text-right text-xs text-stone-500";
        level.textContent = skill.level;
        content.append(name, level);
        item.append(icon, content);
        list.append(item);
      });
      if (list.childElementCount === 0) {
        const empty = document.createElement("li");
        empty.className = "text-sm text-stone-500";
        empty.textContent = "Belum ada data.";
        list.append(empty);
      }
      card.append(heading, list);
      return card;
    });
    skillsContainer.replaceChildren(...cards);
  });
}

const projectGrid = document.querySelector("#project-grid");
if (projectGrid) {
  let projectRecords = [];
  let searchTimer;

  function renderProjects(query = "") {
    const normalizedQuery = query.trim().toLocaleLowerCase("id");
    const filteredProjects = projectRecords.filter((project) => {
      const searchableText = [
        project.title,
        project.category,
        project.summary,
        project.description,
        ...(project.skills || []).map((skill) => skill.name),
      ].filter(Boolean).join(" ").toLocaleLowerCase("id");
      return searchableText.includes(normalizedQuery);
    });
    projectGrid.replaceChildren();

    if (filteredProjects.length === 0) {
      const empty = document.createElement("p");
      empty.className = "col-span-full rounded-xl border border-stone-800 p-6 text-sm text-stone-400";
      empty.textContent = normalizedQuery ? "Tidak ada proyek yang cocok dengan pencarian." : "Belum ada karya yang ditampilkan.";
      projectGrid.append(empty);
      return;
    }

    filteredProjects.forEach((project) => {
      const card = document.createElement("article");
      card.className = "project-card project-card-dynamic overflow-hidden rounded-2xl border border-stone-800 bg-stone-950 transition duration-200 hover:-translate-y-1 hover:border-amber-300/50";
      const art = document.createElement("div");
      art.className = "project-art project-art-dynamic aspect-video !min-h-0 bg-stone-900";
      const imageUrl = safeExternalUrl(project.thumbnail_url || project.image_url);
      if (imageUrl) {
        const image = document.createElement("img");
        image.src = imageUrl;
        image.alt = `Gambar ${project.title}`;
        image.loading = "lazy";
        image.className = "absolute inset-0 h-full w-full object-cover";
        image.addEventListener("error", () => {
          image.remove();
          art.classList.add("project-art-image-fallback");
        }, { once: true });
        art.append(image);
      }
      const category = document.createElement("span");
      category.className = "project-category";
      category.textContent = project.category || "Proyek";
      const artTitle = document.createElement("span");
      artTitle.className = "project-art-title";
      artTitle.textContent = project.title;
      art.append(category, artTitle);

      const details = document.createElement("div");
      details.className = "project-details p-5";
      const copy = document.createElement("span");
      const title = document.createElement("strong");
      title.textContent = project.title;
      const subtitle = document.createElement("small");
      subtitle.textContent = [project.category, project.year].filter(Boolean).join(" · ");
      copy.append(title, subtitle);
      details.append(copy);
      const demoUrl = safeExternalUrl(project.demo_url || project.project_url);
      if (demoUrl) {
        const link = document.createElement("a");
        link.className = "project-type";
        link.href = demoUrl;
        link.target = "_blank";
        link.rel = "noopener noreferrer";
        link.textContent = "LIHAT PROYEK ↗";
        details.append(link);
      }
      const githubUrl = safeExternalUrl(project.github_url);
      if (githubUrl) {
        const link = document.createElement("a");
        link.className = "project-type";
        link.href = githubUrl;
        link.target = "_blank";
        link.rel = "noopener noreferrer";
        link.textContent = "GITHUB ↗";
        details.append(link);
      }
      card.append(art, details);

      if (project.summary || project.description) {
        const description = document.createElement("p");
        description.className = "project-card-description px-5 pb-4 text-sm leading-6 text-stone-400";
        description.textContent = project.summary || project.description;
        card.append(description);
      }
      if (project.skills?.length) {
        const skills = document.createElement("ul");
        skills.className = "flex flex-wrap gap-2 px-5 pb-5";
        project.skills.forEach((skill) => {
          const item = document.createElement("li");
          item.className = "rounded-full border border-stone-700 px-3 py-1 text-xs text-stone-300";
          item.textContent = skill.name;
          skills.append(item);
        });
        card.append(skills);
      }
      if (project.is_sample) {
        const sample = document.createElement("p");
        sample.className = "px-5 pb-5 text-xs text-amber-300";
        sample.textContent = "Data contoh — ganti dengan proyek asli.";
        card.append(sample);
      }
      projectGrid.append(card);
    });
  }

  loadPublicCollection(projectGrid.dataset.projectsEndpoint, (projects) => {
    if (!projects) {
      projectGrid.textContent = "Karya belum dapat dimuat. Silakan coba beberapa saat lagi.";
      return;
    }
    projectRecords = projects;
    renderProjects(document.querySelector("#search-project")?.value || "");
  });

  document.querySelector("#search-project")?.addEventListener("input", (event) => {
    window.clearTimeout(searchTimer);
    const query = event.currentTarget.value;
    searchTimer = window.setTimeout(() => renderProjects(query), 400);
  });
}

const experienceList = document.querySelector("#experience-list");
if (experienceList) {
  loadPublicCollection(experienceList.dataset.endpoint, (experiences) => {
    if (!experiences) {
      experienceList.textContent = "Riwayat belum dapat dimuat. Silakan coba beberapa saat lagi.";
      return;
    }
    if (experiences.length === 0) {
      experienceList.textContent = "Belum ada riwayat yang ditampilkan.";
      return;
    }
    const cards = experiences.map((experience) => {
      const card = document.createElement("article");
      card.className = "relative rounded-2xl border border-stone-800 bg-stone-900/60 p-5";
      const marker = document.createElement("span");
      marker.className = "absolute -left-[33px] top-6 h-4 w-4 rounded-full border-4 border-bg bg-amber-300";
      marker.setAttribute("aria-hidden", "true");
      const dates = document.createElement("p");
      dates.className = "font-mono text-xs uppercase tracking-wider text-amber-300";
      dates.textContent = `${formatPortfolioDate(experience.start_date)} – ${experience.is_current ? "Sekarang" : formatPortfolioDate(experience.end_date)}`;
      const title = document.createElement("h3");
      title.className = "mt-3 text-lg font-semibold text-white";
      title.textContent = experience.title;
      const organization = document.createElement("p");
      organization.className = "mt-1 text-sm text-stone-400";
      organization.textContent = [experience.organization, experience.type].filter(Boolean).join(" · ");
      const description = document.createElement("p");
      description.className = "mt-4 text-sm leading-6 text-stone-300";
      description.textContent = experience.description || "";
      card.append(marker, dates, title, organization, description);
      if (experience.is_sample) {
        const sample = document.createElement("p");
        sample.className = "mt-3 text-xs text-amber-300";
        sample.textContent = "Data contoh — ganti dengan riwayat asli.";
        card.append(sample);
      }
      return card;
    });
    experienceList.replaceChildren(...cards);
  });
}

const certificateList = document.querySelector("#certificate-list");
if (certificateList) {
  loadPublicCollection(certificateList.dataset.certificatesEndpoint, (certificates) => {
    if (!certificates) {
      certificateList.textContent = "Sertifikat belum dapat dimuat. Silakan coba beberapa saat lagi.";
      return;
    }
    if (certificates.length === 0) {
      const empty = document.createElement("div");
      empty.className = "certificate-empty reveal";
      const copy = document.createElement("div");
      copy.className = "certificate-empty-copy";
      const eyebrow = document.createElement("p");
      eyebrow.className = "eyebrow";
      eyebrow.textContent = "KOLEKSI SERTIFIKAT";
      const heading = document.createElement("h2");
      heading.textContent = "Sertifikat akan ditambahkan.";
      const message = document.createElement("p");
      message.textContent = "Belum ada dokumen sertifikat yang ditampilkan saat ini.";
      copy.append(eyebrow, heading, message);
      empty.append(copy);
      certificateList.replaceChildren(empty);
      return;
    }

    const cards = certificates.map((certificate) => {
      const card = document.createElement("article");
      card.className = "certificate-card flex gap-4 rounded-2xl border border-stone-800 bg-stone-950 p-5";
      const title = document.createElement("h2");
      title.className = "text-lg font-semibold text-white";
      title.textContent = certificate.title;
      const issuer = document.createElement("p");
      issuer.className = "mt-2 text-sm text-stone-300";
      issuer.textContent = certificate.issuer;
      const date = document.createElement("small");
      date.className = "mt-3 block text-xs text-stone-500";
      date.textContent = formatPortfolioDate(certificate.issued_date || certificate.issued_at, { year: "numeric", month: "long" });
      const copy = document.createElement("div");
      copy.append(title, issuer, date);
      const credentialUrl = safeExternalUrl(certificate.credential_url);
      if (credentialUrl) {
        const link = document.createElement("a");
        link.className = "mt-3 inline-block text-sm text-amber-300 hover:text-amber-200";
        link.href = credentialUrl;
        link.target = "_blank";
        link.rel = "noopener noreferrer";
        link.textContent = "Lihat kredensial ↗";
        copy.append(link);
      }
      if (certificate.description) {
        const description = document.createElement("p");
        description.className = "mt-3 text-sm leading-6 text-stone-400";
        description.textContent = certificate.description;
        copy.append(description);
      }
      if (certificate.is_sample) {
        const sample = document.createElement("p");
        sample.className = "mt-3 text-xs text-amber-300";
        sample.textContent = "Data contoh — ganti dengan sertifikat asli.";
        copy.append(sample);
      }
      card.append(copy);
      return card;
    });
    certificateList.replaceChildren(...cards);
  });
}

const portraitImage = document.querySelector("#portrait-image");
if (portraitImage?.dataset.profilePhotoUrl) {
  loadPublicCollection(portraitImage.dataset.profilePhotoUrl, (data) => {
    if (data?.url) portraitImage.src = data.url;
  });
}

const menuToggle = document.querySelector("#mobile-menu-toggle");
const mainNavigation = document.querySelector("#main-navigation");
if (menuToggle && mainNavigation) {
  menuToggle.addEventListener("click", () => {
    const isOpen = mainNavigation.classList.toggle("is-open");
    menuToggle.setAttribute("aria-expanded", String(isOpen));
    menuToggle.setAttribute("aria-label", isOpen ? "Tutup navigasi" : "Buka navigasi");
  });
  mainNavigation.addEventListener("click", (event) => {
    if (event.target instanceof Element && event.target.closest("a")) {
      mainNavigation.classList.remove("is-open");
      menuToggle.setAttribute("aria-expanded", "false");
      menuToggle.setAttribute("aria-label", "Buka navigasi");
    }
  });
}

const contactForm = document.querySelector("#contact-form");
if (contactForm) {
  const submitButton = document.querySelector("#contact-submit");
  const submitLabel = document.querySelector("#contact-submit-label");
  const spinner = document.querySelector("#contact-spinner");
  const toast = document.querySelector("#contact-toast");
  const clearFieldErrors = () => {
    contactForm.querySelectorAll("[data-error-for]").forEach((fieldError) => {
      fieldError.textContent = "";
    });
    contactForm.querySelectorAll("[aria-invalid='true']").forEach((field) => {
      field.removeAttribute("aria-invalid");
    });
  };
  const showContactMessage = (message, isError = false) => {
    toast.textContent = message;
    toast.className = `mb-5 rounded-xl border px-4 py-3 text-sm ${isError ? "border-rose-400/40 bg-rose-950/40 text-rose-200" : "border-emerald-400/40 bg-emerald-950/40 text-emerald-200"}`;
  };

  contactForm.addEventListener("submit", async (event) => {
    event.preventDefault();
    clearFieldErrors();
    if (!contactForm.reportValidity()) return;

    submitButton.disabled = true;
    submitLabel.textContent = "Mengirim...";
    spinner.classList.remove("hidden");
    toast.classList.add("hidden");

    try {
      const data = Object.fromEntries(new FormData(contactForm).entries());
      const response = await fetch(contactForm.dataset.endpoint, {
        method: "POST",
        headers: { Accept: "application/json", "Content-Type": "application/json" },
        body: JSON.stringify(data),
      });
      const payload = await response.json();
      if (response.status === 422) {
        Object.entries(payload.errors || {}).forEach(([fieldName, messages]) => {
          const input = contactForm.elements.namedItem(fieldName);
          const errorMessage = contactForm.querySelector(`[data-error-for="${CSS.escape(fieldName)}"]`);
          if (input instanceof HTMLElement) input.setAttribute("aria-invalid", "true");
          if (errorMessage) errorMessage.textContent = messages[0] || "Periksa kembali data ini.";
        });
        showContactMessage(payload.message || "Periksa kembali data yang Anda masukkan.", true);
        return;
      }
      if (!response.ok) throw new Error(payload.message || `Pesan gagal dikirim (${response.status}).`);

      contactForm.reset();
      showContactMessage(payload.message || "Pesan berhasil dikirim. Terima kasih!");
    } catch (error) {
      console.error("Pesan kontak gagal dikirim.", error);
      showContactMessage(error instanceof Error ? error.message : "Pesan gagal dikirim. Silakan coba lagi.", true);
    } finally {
      submitButton.disabled = false;
      submitLabel.textContent = "Kirim Pesan";
      spinner.classList.add("hidden");
    }
  });
}

if (themeToggle) {
  themeToggle.addEventListener("click", () => {
    const nextTheme = root.dataset.theme === "light" ? "dark" : "light";
    root.dataset.theme = nextTheme;
    syncThemeControls();

    try {
      window.localStorage.setItem(themeStorageKey, nextTheme);
    } catch (error) {
      console.error("Preferensi tema tidak dapat disimpan di browser.", error);
    }
  });
}

if (!reduceMotion.matches) {
  root.classList.add("page-entering");
  document.body.addEventListener("animationend", function removePageEntry(event) {
    if (event.animationName !== "page-enter") return;
    root.classList.remove("page-entering");
    document.body.removeEventListener("animationend", removePageEntry);
  });
}

let pageNavigationStarted = false;

document.addEventListener("click", (event) => {
  if (!(event.target instanceof Element)) return;

  const link = event.target.closest("a[href]");
  if (!(link instanceof HTMLAnchorElement)) return;
  if (
    event.defaultPrevented ||
    event.button !== 0 ||
    event.metaKey ||
    event.ctrlKey ||
    event.shiftKey ||
    event.altKey ||
    link.hasAttribute("download") ||
    (link.target && link.target !== "_self")
  ) {
    return;
  }

  const destination = new URL(link.href, window.location.href);
  if (destination.origin !== window.location.origin || destination.pathname === window.location.pathname) return;

  event.preventDefault();
  if (pageNavigationStarted) return;
  pageNavigationStarted = true;

  if (reduceMotion.matches) {
    window.location.assign(destination.href);
    return;
  }

  root.classList.add("page-leaving");
  window.setTimeout(() => window.location.assign(destination.href), 220);
});

const revealItems = document.querySelectorAll(".reveal");
root.classList.add("has-motion");

if ("IntersectionObserver" in window) {
  const revealObserver = new IntersectionObserver(
    (entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.12 },
  );
  revealItems.forEach((item) => revealObserver.observe(item));
} else {
  revealItems.forEach((item) => item.classList.add("is-visible"));
}

const stage = document.querySelector("#lanyard-stage");
const badge = document.querySelector("#id-card");
const clasp = document.querySelector(".lanyard-clasp");
const strapPaths = [
  document.querySelector("#strap-shadow"),
  document.querySelector("#strap-main"),
  document.querySelector("#strap-seam"),
];

if (stage && badge && clasp) {
  const motion = {
    x: 0,
    y: reduceMotion.matches ? 0 : -260,
    velocityX: reduceMotion.matches ? 0 : 1.1,
    velocityY: 0,
    rotationX: 0,
    rotationY: 0,
    rotationVelocityX: 0,
    rotationVelocityY: 0,
    targetRotationX: 0,
    targetRotationY: 0,
    isFlipped: false,
    falling: !reduceMotion.matches,
    dragging: false,
    moved: false,
    suppressClick: false,
    pointerId: null,
    startPointerX: 0,
    startPointerY: 0,
    startX: 0,
    startY: 0,
    startRotationX: 0,
    startRotationY: 0,
    lastFrameTime: 0,
  };

  function clamp(value, min, max) {
    return Math.min(max, Math.max(min, value));
  }

  function nearestEquivalentAngle(target, current) {
    return target + 360 * Math.round((current - target) / 360);
  }

  function setFlipped(isFlipped) {
    motion.isFlipped = isFlipped;
    motion.targetRotationX = nearestEquivalentAngle(0, motion.rotationX);
    motion.targetRotationY = nearestEquivalentAngle(isFlipped ? 180 : 0, motion.rotationY);
    badge.setAttribute("aria-pressed", String(isFlipped));
  }

  function updateLanyard() {
    const stageRect = stage.getBoundingClientRect();
    const badgeRect = badge.getBoundingClientRect();
    const anchorX = stageRect.width / 2;
    const anchorY = 31;
    const endX = badgeRect.left + badgeRect.width / 2 - stageRect.left;
    const endY = badgeRect.top - stageRect.top + 6;
    const verticalDirection = Math.sign(endY - anchorY) || 1;
    const length = Math.max(32, Math.abs(endY - anchorY));
    const curve = verticalDirection * length * 0.48;
    const sidePull = clamp(motion.x * 0.24, -45, 45);
    const path = `M ${anchorX} ${anchorY} C ${anchorX + sidePull} ${anchorY + curve}, ${endX - sidePull} ${endY - curve * 0.55}, ${endX} ${endY}`;

    stage.querySelector("#lanyard-svg").setAttribute("viewBox", `0 0 ${stageRect.width} ${stageRect.height}`);
    strapPaths.forEach((strap) => strap.setAttribute("d", path));
    clasp.style.left = `${endX}px`;
    clasp.style.top = `${endY - 5}px`;
    clasp.style.transform = `translateX(-50%) rotate(${clamp(motion.x * 0.12, -16, 16)}deg)`;
  }

  function renderBadge() {
    const tilt = clamp(motion.x * 0.095 + motion.velocityX * 0.9, -17, 17);
    badge.style.transform = `translate(calc(-50% + ${motion.x}px), ${motion.y}px) rotate(${tilt}deg) rotateX(${motion.rotationX}deg) rotateY(${motion.rotationY}deg)`;
    updateLanyard();
  }

  function animate(time) {
    const frameScale = motion.lastFrameTime
      ? Math.min((time - motion.lastFrameTime) / (1000 / 60), 2)
      : 1;
    motion.lastFrameTime = time;

    if (!motion.dragging) {
      if (motion.falling) {
        motion.velocityY += 0.62 * frameScale;
        motion.velocityX += -motion.x * 0.002 * frameScale;
        motion.velocityX *= Math.pow(0.998, frameScale);
        motion.velocityY *= Math.pow(0.999, frameScale);
        motion.x += motion.velocityX * frameScale;
        motion.y += motion.velocityY * frameScale;

        if (motion.y >= 0) {
          motion.y = 0;
          motion.velocityY *= -0.28;
          motion.falling = false;
        }
      } else {
        const idleX = reduceMotion.matches ? 0 : Math.sin(time / 1450) * 3;
        const idleY = reduceMotion.matches ? 0 : Math.sin(time / 920) * 1.5;
        motion.velocityX += (idleX - motion.x) * 0.012 * frameScale;
        motion.velocityY += (idleY - motion.y) * 0.014 * frameScale;
        motion.velocityX *= Math.pow(0.96, frameScale);
        motion.velocityY *= Math.pow(0.96, frameScale);
        motion.x += motion.velocityX * frameScale;
        motion.y += motion.velocityY * frameScale;
      }

      motion.rotationVelocityX += (motion.targetRotationX - motion.rotationX) * 0.045 * frameScale;
      motion.rotationVelocityY += (motion.targetRotationY - motion.rotationY) * 0.045 * frameScale;
      motion.rotationVelocityX *= Math.pow(0.82, frameScale);
      motion.rotationVelocityY *= Math.pow(0.82, frameScale);
      motion.rotationX += motion.rotationVelocityX * frameScale;
      motion.rotationY += motion.rotationVelocityY * frameScale;

      if (Math.abs(motion.targetRotationX - motion.rotationX) < 0.2 && Math.abs(motion.rotationVelocityX) < 0.2) {
        motion.rotationX = 0;
        motion.targetRotationX = 0;
        motion.rotationVelocityX = 0;
      }
      if (Math.abs(motion.targetRotationY - motion.rotationY) < 0.2 && Math.abs(motion.rotationVelocityY) < 0.2) {
        motion.rotationY = motion.isFlipped ? 180 : 0;
        motion.targetRotationY = motion.rotationY;
        motion.rotationVelocityY = 0;
      }
    }

    renderBadge();
    window.requestAnimationFrame(animate);
  }

  badge.addEventListener("pointerdown", (event) => {
    if (event.button !== 0) return;
    motion.dragging = true;
    motion.moved = false;
    motion.pointerId = event.pointerId;
    motion.suppressClick = false;
    motion.startPointerX = event.clientX;
    motion.startPointerY = event.clientY;
    motion.startX = motion.x;
    motion.startY = motion.y;
    motion.startRotationX = motion.rotationX;
    motion.startRotationY = motion.rotationY;
    motion.targetRotationX = motion.rotationX;
    motion.targetRotationY = motion.rotationY;
    motion.rotationVelocityX = 0;
    motion.rotationVelocityY = 0;
    motion.falling = false;
    motion.velocityX = 0;
    motion.velocityY = 0;
    badge.setPointerCapture(event.pointerId);
  });

  badge.addEventListener("dragstart", (event) => event.preventDefault());

  badge.addEventListener("pointermove", (event) => {
    if (!motion.dragging || event.pointerId !== motion.pointerId) return;
    const deltaX = event.clientX - motion.startPointerX;
    const deltaY = event.clientY - motion.startPointerY;
    if (Math.abs(deltaX) > 4 || Math.abs(deltaY) > 4) motion.moved = true;
    if (!motion.moved) return;

    motion.x = motion.startX + deltaX;
    motion.y = motion.startY + deltaY;
    motion.rotationX = motion.startRotationX - deltaY * 0.8;
    motion.rotationY = motion.startRotationY + deltaX * 0.8;
    motion.targetRotationX = motion.rotationX;
    motion.targetRotationY = motion.rotationY;
    motion.rotationVelocityX = 0;
    motion.rotationVelocityY = 0;
    motion.velocityX = 0;
    motion.velocityY = 0;
    renderBadge();
  });

  function releaseBadge(event) {
    if (!motion.dragging || event.pointerId !== motion.pointerId) return;
    const wasDragged = motion.moved;
    motion.dragging = false;
    motion.pointerId = null;
    motion.moved = false;

    if (wasDragged) {
      motion.suppressClick = event.type === "pointerup";
      setFlipped(false);
    }
  }

  badge.addEventListener("click", (event) => {
    if (motion.suppressClick && event.detail > 0) {
      motion.suppressClick = false;
      event.preventDefault();
      return;
    }

    motion.suppressClick = false;
    setFlipped(!motion.isFlipped);
  });

  badge.addEventListener("pointerup", releaseBadge);
  badge.addEventListener("pointercancel", releaseBadge);
  badge.addEventListener("lostpointercapture", () => {
    motion.dragging = false;
    motion.pointerId = null;
  });
  window.addEventListener("resize", updateLanyard);
  renderBadge();
  window.requestAnimationFrame(animate);
}
