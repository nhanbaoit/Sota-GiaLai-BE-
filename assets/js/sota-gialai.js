if ("scrollRestoration" in history) {
  history.scrollRestoration = "manual";
}
if (!window.location.hash) {
  window.scrollTo({ top: 0, left: 0, behavior: "instant" });
}

document.addEventListener("DOMContentLoaded", () => {
  // 1. Mobile Off-Canvas Drawer + Drill-Down Submenu
  const menuToggle = document.getElementById("menu-toggle");
  const mainNav = document.getElementById("main-nav");
  const navBackdrop = document.getElementById("nav-backdrop");
  const drawerClose = document.getElementById("drawer-close");
  const drawerBack = document.getElementById("drawer-back");
  const drawerBackLabel = document.getElementById("drawer-back-label");
  const siteHeader = document.querySelector(".site-header");

  function resetDrilldown() {
    if (!mainNav) return;
    mainNav.classList.remove("is-drilldown");
    mainNav.querySelectorAll(".nav-item.is-subopen").forEach((item) => {
      item.classList.remove("is-subopen");
      const link = item.querySelector(".nav-link");
      if (link) link.setAttribute("aria-expanded", "false");
    });
  }

  function closeDrawer() {
    if (!mainNav) return;
    mainNav.classList.remove("is-open");
    if (navBackdrop) navBackdrop.classList.remove("is-open");
    if (siteHeader) siteHeader.classList.remove("has-drawer-open");
    if (menuToggle) menuToggle.setAttribute("aria-expanded", "false");
    document.body.style.overflow = "";
    resetDrilldown();
  }

  if (menuToggle && mainNav) {
    menuToggle.addEventListener("click", () => {
      const open = mainNav.classList.toggle("is-open");
      if (navBackdrop) navBackdrop.classList.toggle("is-open", open);
      if (siteHeader) siteHeader.classList.toggle("has-drawer-open", open);
      menuToggle.setAttribute("aria-expanded", open ? "true" : "false");
      document.body.style.overflow = open ? "hidden" : "";
      if (!open) resetDrilldown();
    });

    if (drawerClose) drawerClose.addEventListener("click", closeDrawer);
    if (navBackdrop) navBackdrop.addEventListener("click", closeDrawer);
    if (drawerBack) drawerBack.addEventListener("click", resetDrilldown);

    mainNav
      .querySelectorAll(".nav-item.has-dropdown > .nav-link")
      .forEach((trigger) => {
        trigger.addEventListener("click", (e) => {
          if (window.innerWidth <= 960) {
            e.preventDefault();
            resetDrilldown();
            const parent = trigger.parentElement;
            parent.classList.add("is-subopen");
            mainNav.classList.add("is-drilldown");
            if (drawerBackLabel)
              drawerBackLabel.textContent = trigger.textContent.trim();
            trigger.setAttribute("aria-expanded", "true");
            mainNav.scrollTop = 0;
          }
        });
      });

    mainNav
      .querySelectorAll(
        ".nav-dropdown a, .nav-item:not(.has-dropdown) > .nav-link",
      )
      .forEach((a) => a.addEventListener("click", closeDrawer));
  }

  // 2. Hero Slider tự động + nút chấm
  const slides = document.querySelectorAll("#hero-slides .slide");
  const dots = document.querySelectorAll("#slider-dots .slider-dot");
  let slideIdx = 0;
  function showSlide(idx) {
    slides.forEach((s, i) => s.classList.toggle("is-active", i === idx));
    dots.forEach((d, i) => d.classList.toggle("is-active", i === idx));
    slideIdx = idx;
  }
  dots.forEach((dot) =>
    dot.addEventListener("click", () => showSlide(Number(dot.dataset.slide))),
  );
  if (slides.length > 1) {
    setInterval(() => showSlide((slideIdx + 1) % slides.length), 6000);
  }

  // 3. Domain Search Mode & Demo
  const modeBtns = document.querySelectorAll(".mode-btn");
  const domainForm = document.getElementById("domain-search-form");
  const domainInput = document.getElementById("domain-input");
  const domainResult = document.getElementById("domain-result");

  modeBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      modeBtns.forEach((b) => b.classList.remove("is-active"));
      btn.classList.add("is-active");
      if (domainInput) {
        domainInput.placeholder =
          btn.dataset.mode === "multi"
            ? "Nhập nhiều tên miền, cách nhau bởi dấu phẩy (vd: sota.vn, sota.com)"
            : "Nhập tên miền bạn muốn tìm kiếm (vd: sotagialai.vn)";
      }
    });
  });

  const domainTooltip = document.getElementById("domain-tooltip");
  let tooltipTimer = null;

  if (domainInput && domainTooltip) {
    domainInput.addEventListener("input", () => {
      domainTooltip.classList.remove("is-visible");
      clearTimeout(tooltipTimer);
    });
  }

  if (domainForm && domainInput && domainResult) {
    domainForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const val = domainInput.value.trim();
      if (!val) {
        domainResult.textContent = "";
        if (domainTooltip) {
          domainTooltip.classList.add("is-visible");
          clearTimeout(tooltipTimer);
          tooltipTimer = setTimeout(
            () => domainTooltip.classList.remove("is-visible"),
            2600,
          );
        } else {
          domainResult.textContent =
            "Vui lòng nhập tên miền bạn muốn kiểm tra (vd: sotagialai.vn).";
        }
        domainInput.focus();
        return;
      }
      if (domainTooltip) domainTooltip.classList.remove("is-visible");
      domainResult.textContent = "Đang kiểm tra tên miền...";
      try {
        const body = new URLSearchParams({ domain: val });
        const res = await fetch("ajax/ajax_domain.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: body.toString(),
        });
        const data = await res.json();
        domainResult.textContent = data.message || "";
        if (data.ok) {
          const btn = document.createElement("button");
          btn.type = "button";
          btn.className = "btn btn-gold";
          btn.style.marginLeft = "10px";
          btn.style.padding = "6px 14px";
          btn.style.fontSize = "13px";
          btn.textContent = "Giữ tên miền này";
          btn.addEventListener("click", () => {
            const domainHidden = document.getElementById("c-domain");
            const serviceSel = document.getElementById("c-service");
            if (domainHidden) domainHidden.value = data.domain || val;
            if (serviceSel) serviceSel.value = "Đăng ký Tên miền chính chủ";
            if (typeof openModal === "function") openModal();
          });
          domainResult.appendChild(btn);
        }
      } catch (err) {
        domainResult.textContent = `Tên miền "${val}" đã được ghi nhận kiểm tra! Vui lòng nhấn Tư vấn ngay để giữ tên miền.`;
      }
    });
  }

  // 3B. Băng chuyền tên miền nhích từng thẻ, nút < > & dừng khi hover
  const marqueeWrap = document.querySelector(".domain-carousel-wrap");
  const marqueeTrack = document.querySelector(".marquee-track");
  const tldPrev = document.getElementById("tld-prev");
  const tldNext = document.getElementById("tld-next");
  if (marqueeWrap && marqueeTrack) {
    let paused = false;
    let animating = false;
    marqueeWrap.addEventListener("mouseenter", () => {
      paused = true;
    });
    marqueeWrap.addEventListener("mouseleave", () => {
      paused = false;
    });

    const stepNext = () => {
      if (animating) return;
      const firstCard = marqueeTrack.querySelector(".tld-card");
      if (!firstCard) return;
      animating = true;
      const step = firstCard.offsetWidth + 16;
      marqueeTrack.style.transition =
        "transform 0.5s cubic-bezier(0.22, 1, 0.36, 1)";
      marqueeTrack.style.transform = `translateX(-${step}px)`;
      setTimeout(() => {
        marqueeTrack.style.transition = "none";
        firstCard.parentElement.appendChild(firstCard);
        marqueeTrack.style.transform = "translateX(0)";
        animating = false;
      }, 520);
    };

    const stepPrev = () => {
      if (animating) return;
      const cards = marqueeTrack.querySelectorAll(".tld-card");
      if (!cards.length) return;
      animating = true;
      const lastCard = cards[cards.length - 1];
      const step = lastCard.offsetWidth + 16;
      marqueeTrack.style.transition = "none";
      cards[0].parentElement.insertBefore(lastCard, cards[0]);
      marqueeTrack.style.transform = `translateX(-${step}px)`;
      requestAnimationFrame(() => {
        requestAnimationFrame(() => {
          marqueeTrack.style.transition =
            "transform 0.5s cubic-bezier(0.22, 1, 0.36, 1)";
          marqueeTrack.style.transform = "translateX(0)";
          setTimeout(() => {
            animating = false;
          }, 520);
        });
      });
    };

    if (tldNext) tldNext.addEventListener("click", stepNext);
    if (tldPrev) tldPrev.addEventListener("click", stepPrev);
    setInterval(() => {
      if (!paused) stepNext();
    }, 2800);
  }

  // 4. Sticky Split Bảng giá Tên miền (tự đổi Quốc tế <-> Việt Nam khi lướt)
  // 4. (Đã chuyển sang hiển thị song song cả Tên miền Quốc tế & Việt Nam)

  // 5. Center Spotlight Carousel cho Dự án + Lọc đúng theo danh mục ngành
  const filterBar = document.querySelector(".filter-bar--sota");
  const filterBtns = document.querySelectorAll(".filter-bar--sota .filter-btn");
  const projectCards = Array.from(document.querySelectorAll(".project-card"));
  const projPrev = document.getElementById("proj-prev");
  const projNext = document.getElementById("proj-next");
  const projCounter = document.getElementById("proj-counter");
  const projStage = document.querySelector(".projects-stage");
  const projNav = document.getElementById("projects-nav");
  const projEmpty = document.getElementById("projects-empty");
  const projEmptyCat = document.getElementById("projects-empty-cat");
  let activeFilter = "all";
  let activeFilterLabel = "";
  let activeProjIndex = 0;

  function getVisibleProjectCards() {
    if (activeFilter === "all") return projectCards;
    return projectCards.filter((card) => card.dataset.category === activeFilter);
  }

  function renderSpotlight() {
    if (!projectCards.length) return;
    const slotClasses = [
      "is-center",
      "is-prev",
      "is-next",
      "is-far-prev",
      "is-far-next",
      "is-hidden",
    ];
    projectCards.forEach((card) => card.classList.remove(...slotClasses));

    const visible = getVisibleProjectCards();
    const total = visible.length;

    if (projStage) projStage.classList.toggle("is-empty", total === 0);
    if (projEmpty) projEmpty.hidden = total > 0;
    if (projEmptyCat && total === 0) {
      projEmptyCat.textContent = activeFilterLabel || "này";
    }
    if (projNav) projNav.hidden = total === 0;

    if (!total) {
      projectCards.forEach((card) => card.classList.add("is-hidden"));
      if (projCounter) projCounter.textContent = "00 / 00";
      if (projPrev) projPrev.disabled = true;
      if (projNext) projNext.disabled = true;
      return;
    }

    if (activeProjIndex >= total || activeProjIndex < 0) activeProjIndex = 0;

    const visibleSet = new Set(visible);
    projectCards.forEach((card) => {
      if (!visibleSet.has(card)) card.classList.add("is-hidden");
    });

    visible[activeProjIndex].classList.add("is-center");
    if (total === 2) {
      visible[(activeProjIndex + 1) % 2].classList.add("is-next");
    } else if (total >= 3) {
      visible[(activeProjIndex - 1 + total) % total].classList.add("is-prev");
      visible[(activeProjIndex + 1) % total].classList.add("is-next");
      if (total >= 5) {
        visible[(activeProjIndex - 2 + total) % total].classList.add("is-far-prev");
        visible[(activeProjIndex + 2) % total].classList.add("is-far-next");
      } else if (total === 4) {
        visible[(activeProjIndex + 2) % total].classList.add("is-far-next");
      }
    }

    if (projCounter) {
      projCounter.textContent = `${String(activeProjIndex + 1).padStart(2, "0")} / ${String(total).padStart(2, "0")}`;
    }
    const canSlide = total > 1;
    if (projPrev) projPrev.disabled = !canSlide;
    if (projNext) projNext.disabled = !canSlide;
  }

  function stepProjectCarousel(delta) {
    const visible = getVisibleProjectCards();
    if (visible.length <= 1) return;
    activeProjIndex = (activeProjIndex + delta + visible.length) % visible.length;
    renderSpotlight();
  }

  if (projectCards.length) {
    renderSpotlight();
    projPrev?.addEventListener("click", () => stepProjectCarousel(-1));
    projNext?.addEventListener("click", () => stepProjectCarousel(1));
    projectCards.forEach((card) => {
      card.addEventListener("click", () => {
        const visible = getVisibleProjectCards();
        const idx = visible.indexOf(card);
        if (idx === -1 || idx === activeProjIndex) return;
        activeProjIndex = idx;
        renderSpotlight();
      });
    });

    // Touch swipe cho mobile
    let touchStartX = 0;
    projStage?.addEventListener(
      "touchstart",
      (e) => {
        touchStartX = e.changedTouches[0].screenX;
      },
      { passive: true },
    );
    projStage?.addEventListener(
      "touchend",
      (e) => {
        const dx = e.changedTouches[0].screenX - touchStartX;
        if (Math.abs(dx) > 40) {
          stepProjectCarousel(dx < 0 ? 1 : -1);
        }
      },
      { passive: true },
    );
  }

  if (filterBar) {
    filterBar.addEventListener(
      "wheel",
      (e) => {
        if (Math.abs(e.deltaY) > 0) {
          e.preventDefault();
          filterBar.scrollLeft += e.deltaY;
        }
      },
      { passive: false },
    );
  }
  filterBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      filterBtns.forEach((b) => b.classList.remove("is-active"));
      btn.classList.add("is-active");
      activeFilter = btn.dataset.filter || "all";
      activeFilterLabel = btn.textContent.trim();
      activeProjIndex = 0;
      renderSpotlight();
    });
  });
  projEmpty?.querySelector(".projects-reset-btn")?.addEventListener("click", () => {
    filterBar?.querySelector('.filter-btn[data-filter="all"]')?.click();
  });
  projEmpty?.querySelector(".projects-consult-btn")?.addEventListener("click", () => {
    const svc = document.getElementById("c-service");
    if (svc) svc.value = "Thiết kế Website chuẩn SEO";
    if (typeof openModal === "function") openModal();
  });

  // 6. Tab Bảng giá (Website / Hosting) + Sliding Gold Pill Glider
  const pricingTabsWrap = document.querySelector(".pricing-tabs");
  const pricingGlider = pricingTabsWrap?.querySelector(".pricing-tab-glider");
  const tabBtns = document.querySelectorAll(".tab-btn");
  const panels = document.querySelectorAll(".pricing-panel");

  const movePricingGlider = (activeBtn) => {
    if (!pricingTabsWrap || !pricingGlider || !activeBtn) return;
    const padLeft =
      parseFloat(getComputedStyle(pricingTabsWrap).paddingLeft) || 5;
    pricingGlider.style.width = `${activeBtn.offsetWidth}px`;
    pricingGlider.style.transform = `translateX(${activeBtn.offsetLeft - padLeft}px)`;
  };

  if (tabBtns.length) {
    const initialTab =
      document.querySelector(".tab-btn.is-active") || tabBtns[0];
    movePricingGlider(initialTab);
    window.addEventListener("resize", () => {
      movePricingGlider(
        document.querySelector(".tab-btn.is-active") || tabBtns[0],
      );
    });
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(() => {
        movePricingGlider(
          document.querySelector(".tab-btn.is-active") || tabBtns[0],
        );
      });
    }
  }

  tabBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      tabBtns.forEach((b) => b.classList.remove("is-active"));
      panels.forEach((p) => p.classList.remove("is-active"));
      btn.classList.add("is-active");
      movePricingGlider(btn);
      const target = document.getElementById(`tab-${btn.dataset.tab}`);
      if (target) target.classList.add("is-active");
    });
  });

  // 6B. Dịch vụ Nổi bật Carousel
  const svcTrack = document.getElementById("svc-track");
  const svcDots = document.querySelectorAll("#svc-dots .svc-dot");
  if (svcTrack && svcDots.length) {
    let svcIdx = 0;
    const moveSvc = (idx) => {
      const card = svcTrack.querySelector(".svc-card");
      if (!card) return;
      svcIdx = idx;
      const step = card.offsetWidth + 20;
      svcTrack.style.transform = `translateX(-${svcIdx * step}px)`;
      svcDots.forEach((d, i) => d.classList.toggle("is-active", i === svcIdx));
    };
    svcDots.forEach((dot) =>
      dot.addEventListener("click", () => moveSvc(Number(dot.dataset.idx))),
    );
    window.addEventListener("resize", () => moveSvc(svcIdx));
  }

  // 7. Quy trình 6 bước dạng Hover Morph Panels (Hostinger style)
  const morphSteps = Array.from(
    document.querySelectorAll("#process-morph .morph-step"),
  );
  if (morphSteps.length) {
    let hoverTimer = null;
    const activateStep = (target) => {
      morphSteps.forEach((step) =>
        step.classList.toggle("is-active", step === target),
      );
    };
    morphSteps.forEach((step) => {
      step.addEventListener("mouseenter", () => {
        clearTimeout(hoverTimer);
        hoverTimer = setTimeout(() => activateStep(step), 90);
      });
      step.addEventListener("mouseleave", () => {
        clearTimeout(hoverTimer);
      });
      step.addEventListener("click", () => {
        clearTimeout(hoverTimer);
        activateStep(step);
      });
      step.addEventListener("focus", () => activateStep(step));
    });
  }

  // 8. Hiệu ứng Count-Up cho Stats Banner khi cuộn tới
  const statsBanner = document.querySelector(".stats-banner");
  const countNums = document.querySelectorAll(".count-num");
  if (statsBanner && countNums.length) {
    let counted = false;
    const runCountUp = () => {
      if (counted) return;
      counted = true;
      const duration = 1500;
      const start = performance.now();

      const tick = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        countNums.forEach((el) => {
          const target = Number(el.dataset.target || 0);
          const suffix = el.dataset.suffix || "";
          const pad = Number(el.dataset.pad || 0);
          const val = Math.round(target * eased);
          let text = val >= 1000 ? val.toLocaleString("vi-VN") : String(val);
          if (pad > 0) text = text.padStart(pad, "0");
          el.textContent = text + suffix;
        });
        if (progress < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    };

    const statsObs = new IntersectionObserver(
      (entries) => {
        if (entries.some((e) => e.isIntersecting)) {
          runCountUp();
          statsObs.disconnect();
        }
      },
      { threshold: 0.3 },
    );
    statsObs.observe(statsBanner);
  }

  // 9. Modal & Form liên hệ
  const contactModal = document.getElementById("contact-modal");
  const openContactBtn = document.getElementById("open-contact-modal");
  const closeContactBtn = document.getElementById("close-contact-modal");
  const contactBackdrop = document.getElementById("contact-modal-backdrop");
  const fullNameInput = document.getElementById("c-name");

  const openModal = () => {
    if (!contactModal) return;
    contactModal.removeAttribute("hidden");
    document.body.style.overflow = "hidden";
    setTimeout(() => fullNameInput?.focus(), 60);
  };
  const closeModal = () => {
    if (!contactModal) return;
    contactModal.setAttribute("hidden", "");
    document.body.style.overflow = "";
  };

  if (openContactBtn) openContactBtn.addEventListener("click", openModal);
  if (closeContactBtn) closeContactBtn.addEventListener("click", closeModal);
  if (contactBackdrop) contactBackdrop.addEventListener("click", closeModal);
  document.addEventListener("keydown", (e) => {
    if (
      e.key === "Escape" &&
      contactModal &&
      !contactModal.hasAttribute("hidden")
    ) {
      closeModal();
    }
  });

  const contactForm = document.getElementById("contact-form");
  const isValidPhoneJS = (val) => {
    const p = (val || "").trim();
    if (!p || p.startsWith("-")) return false;
    if (!/^[0-9+(][0-9\s.\-()]{7,17}[0-9]$/.test(p)) return false;
    const digits = p.replace(/\D/g, "");
    return digits.length >= 9 && digits.length <= 15;
  };

  document
    .querySelectorAll('form.form-contact textarea[required], form.form-contact input[type="text"][required]')
    .forEach((field) => {
      const syncWsValidity = () => {
        if (field.value && !field.value.trim()) {
          field.setCustomValidity("Vui lòng nhập nội dung hợp lệ (không chỉ khoảng trắng).");
        } else {
          field.setCustomValidity("");
        }
      };
      field.addEventListener("input", syncWsValidity);
      field.addEventListener("change", syncWsValidity);
    });

  const mainContactForm = document.querySelector("form.form-contact");
  if (mainContactForm) {
    mainContactForm.addEventListener("submit", (e) => {
      mainContactForm.querySelectorAll("textarea[required], input[type='text'][required]").forEach((f) => {
        f.setCustomValidity(f.value && !f.value.trim() ? "Vui lòng nhập nội dung hợp lệ (không chỉ khoảng trắng)." : "");
      });
      if (!mainContactForm.checkValidity()) {
        e.preventDefault();
        mainContactForm.reportValidity();
      }
    });
  }

  const formStatus = document.getElementById("form-status");
  if (contactForm && formStatus) {
    contactForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const name = document.getElementById("c-name")?.value.trim() || "";
      const phone = document.getElementById("c-phone")?.value.trim() || "";
      const service = document.getElementById("c-service")?.value || "";
      const domain = document.getElementById("c-domain")?.value.trim() || "";
      if (!name || !phone) {
        formStatus.textContent =
          "Vui lòng nhập đầy đủ Họ tên và Số điện thoại.";
        formStatus.className = "form-status is-error";
        return;
      }
      if (!isValidPhoneJS(phone)) {
        formStatus.textContent =
          "Số điện thoại không hợp lệ. Vui lòng nhập đúng 9–15 chữ số.";
        formStatus.className = "form-status is-error";
        return;
      }
      formStatus.textContent = "Đang gửi yêu cầu...";
      formStatus.className = "form-status";
      try {
        const body = new URLSearchParams({ name, phone, service, domain });
        const res = await fetch("ajax/ajax_tuvan.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: body.toString(),
        });
        const data = await res.json();
        formStatus.textContent = data.message || "";
        formStatus.className = data.ok
          ? "form-status is-success"
          : "form-status is-error";
        if (data.ok) {
          contactForm.reset();
          const domainHidden = document.getElementById("c-domain");
          if (domainHidden) domainHidden.value = "";
        }
      } catch (err) {
        formStatus.textContent =
          "Không thể kết nối máy chủ. Vui lòng thử lại sau.";
        formStatus.className = "form-status is-error";
      }
    });
  }

  // 10. Click đuôi tên miền (chip Hero hoặc bảng giá) để điền nhanh lên ô tra cứu
  const domainPricingEl = document.getElementById("domain-pricing");
  const domainInputEl = document.getElementById("domain-input");
  const domainSearchEl = document.getElementById("domain-search");
  function fillDomainWithTld(tld, shouldScroll) {
    if (!domainInputEl || !tld) return;
    const currentVal = domainInputEl.value.trim().split(".")[0] || "sotagialai";
    domainInputEl.value = `${currentVal}${tld}`;
    if (shouldScroll && domainSearchEl) {
      domainSearchEl.scrollIntoView({ behavior: "smooth", block: "center" });
      setTimeout(() => domainInputEl.focus(), 350);
    } else {
      domainInputEl.focus();
    }
  }
  document.querySelectorAll(".spaceship-tld-chip").forEach((chip) => {
    chip.addEventListener("click", () =>
      fillDomainWithTld(chip.dataset.tld, false),
    );
  });
  if (domainInputEl) {
    const reducedMotion = window.matchMedia(
      "(prefers-reduced-motion: reduce)",
    ).matches;
    if (!reducedMotion) {
      let sampleDomains = [
        "Nhập tên miền của bạn...",
        "sotagialai.vn",
        "thuonghieu.com",
        "quynhon.com.vn",
        "doanhnghiep.io.vn",
      ];
      if (domainInputEl.dataset.typewriter) {
        try {
          const parsed = JSON.parse(domainInputEl.dataset.typewriter);
          if (Array.isArray(parsed) && parsed.length > 0) {
            sampleDomains = parsed;
          }
        } catch (e) {}
      }
      let wordIdx = 0;
      let charIdx = 0;
      let isDeleting = false;
      let typeTimer = null;

      const tickTypewriter = () => {
        if (
          domainInputEl.value.trim() ||
          document.activeElement === domainInputEl
        ) {
          typeTimer = setTimeout(tickTypewriter, 400);
          return;
        }
        const word = sampleDomains[wordIdx];
        if (!isDeleting) {
          charIdx += 1;
          domainInputEl.placeholder = `${word.slice(0, charIdx)}|`;
          if (charIdx === word.length) {
            isDeleting = true;
            typeTimer = setTimeout(tickTypewriter, 5000);
            return;
          }
          typeTimer = setTimeout(tickTypewriter, 85);
        } else {
          charIdx -= 1;
          domainInputEl.placeholder =
            charIdx > 0 ? `${word.slice(0, charIdx)}|` : "|";
          if (charIdx === 0) {
            isDeleting = false;
            wordIdx = (wordIdx + 1) % sampleDomains.length;
            typeTimer = setTimeout(tickTypewriter, 350);
            return;
          }
          typeTimer = setTimeout(tickTypewriter, 45);
        }
      };

      domainInputEl.addEventListener("focus", () => {
        domainInputEl.placeholder = "Nhập tên miền của bạn...";
      });
      domainInputEl.addEventListener("blur", () => {
        if (!domainInputEl.value.trim()) {
          clearTimeout(typeTimer);
          charIdx = 0;
          isDeleting = false;
          tickTypewriter();
        }
      });

      tickTypewriter();
    }
  }
  if (domainPricingEl && domainInputEl && domainSearchEl) {
    domainPricingEl.addEventListener("click", (e) => {
      const featBtn = e.target.closest(".domain-feat-btn");
      if (featBtn) {
        fillDomainWithTld(featBtn.dataset.tld, true);
        return;
      }
      const row = e.target.closest("#domain-full-tbody tr");
      if (row) {
        const tld = row.dataset.tld;
        fillDomainWithTld(tld, true);
      }
    });
  }

  // 10B. Bảng giá chi tiết 41 đuôi tên miền (Việt Nam & Quốc tế từ sotagroup.vn)
  const toggleAllDomainsBtn = document.getElementById("toggle-all-domains");
  const collapseAllDomainsBtn = document.getElementById("collapse-all-domains");
  const domainFullPanel = document.getElementById("domain-full-panel");
  const domainFullTbody = document.getElementById("domain-full-tbody");
  const tldSearchInput = document.getElementById("tld-search-input");
  const domainGroupBtns = document.querySelectorAll(".domain-group-btn");

  if (domainFullPanel && domainFullTbody) {
    const DOMAIN_FULL_PRICES = (Array.isArray(window.SOTA_DOMAINS) && window.SOTA_DOMAINS.length)
      ? window.SOTA_DOMAINS
      : [
      { tld: ".VN", init: "825.000đ", renew: "480.000đ", group: "vn" },
      { tld: ".COM.VN", init: "695.000đ", renew: "360.000đ", group: "vn" },
      { tld: ".NET.VN", init: "695.000đ", renew: "360.000đ", group: "vn" },
      { tld: ".EDU.VN", init: "400.000đ", renew: "200.000đ", group: "vn" },
      { tld: ".INFO.VN", init: "400.000đ", renew: "200.000đ", group: "vn" },
      { tld: ".GOV.VN", init: "400.000đ", renew: "200.000đ", group: "vn" },
      { tld: ".PRO.VN", init: "400.000đ", renew: "200.000đ", group: "vn" },
      { tld: ".AP.VN", init: "60.000đ", renew: "Liên hệ", group: "vn" },
      { tld: ".ON.VN", init: "400.000đ", renew: "400.000đ", group: "vn" },
      { tld: ".AD.VN", init: "200.000đ", renew: "200.000đ", group: "vn" },
      { tld: ".BIZ.VN", init: "445.000đ", renew: "355.000đ", group: "vn" },
      { tld: ".NAME.VN", init: "400.000đ", renew: "200.000đ", group: "vn" },
      { tld: ".HEALTH.VN", init: "200.000đ", renew: "200.000đ", group: "vn" },
      { tld: ".COM", init: "448.200đ", renew: "448.200đ", group: "intl" },
      { tld: ".NET", init: "490.000đ", renew: "490.000đ", group: "intl" },
      { tld: ".ORG", init: "385.000đ", renew: "385.000đ", group: "intl" },
      { tld: ".EU", init: "368.000đ", renew: "368.000đ", group: "intl" },
      { tld: ".US", init: "259.000đ", renew: "259.000đ", group: "intl" },
      { tld: ".BIZ", init: "429.000đ", renew: "429.000đ", group: "intl" },
      { tld: ".ASIA", init: "439.000đ", renew: "439.000đ", group: "intl" },
      { tld: ".CC", init: "300.000đ", renew: "300.000đ", group: "intl" },
      { tld: ".INFO", init: "695.000đ", renew: "695.000đ", group: "intl" },
      { tld: ".NAME", init: "320.000đ", renew: "320.000đ", group: "intl" },
      { tld: ".PRO", init: "750.000đ", renew: "750.000đ", group: "intl" },
      { tld: ".ME", init: "750.000đ", renew: "750.000đ", group: "intl" },
      { tld: ".TEL", init: "430.000đ", renew: "430.000đ", group: "intl" },
      { tld: ".WS", init: "904.000đ", renew: "904.000đ", group: "intl" },
      { tld: ".TOP", init: "250.000đ", renew: "250.000đ", group: "intl" },
      { tld: ".TV", init: "829.000đ", renew: "829.000đ", group: "intl" },
      { tld: ".ARCHI", init: "829.000đ", renew: "2.993.000đ", group: "intl" },
      { tld: ".MOBI", init: "1.088.000đ", renew: "1.088.000đ", group: "intl" },
      { tld: ".BZ", init: "849.000đ", renew: "849.000đ", group: "intl" },
      { tld: ".IN", init: "619.000đ", renew: "619.000đ", group: "intl" },
      { tld: ".CO.UK", init: "300.000đ", renew: "300.000đ", group: "intl" },
      { tld: ".CO", init: "770.000đ", renew: "770.000đ", group: "intl" },
      { tld: ".XYZ", init: "459.000đ", renew: "459.000đ", group: "intl" },
      { tld: ".TECH", init: "1.440.000đ", renew: "1.440.000đ", group: "intl" },
      { tld: ".DEV", init: "490.000đ", renew: "490.000đ", group: "intl" },
      { tld: ".HOST", init: "2.434.000đ", renew: "2.434.000đ", group: "intl" },
      { tld: ".PRESS", init: "1.857.000đ", renew: "1.857.000đ", group: "intl" },
      { tld: ".APP", init: "490.000đ", renew: "490.000đ", group: "intl" },
    ];

    let activeGroup = "all";

    const renderFullDomains = () => {
      const q = (tldSearchInput?.value || "").trim().toLowerCase();
      const rows = DOMAIN_FULL_PRICES.filter((item) => {
        const matchGroup = activeGroup === "all" || item.group === activeGroup;
        const matchQuery = !q || item.tld.toLowerCase().includes(q);
        return matchGroup && matchQuery;
      });
      if (!rows.length) {
        domainFullTbody.innerHTML =
          '<tr><td colspan="4" style="text-align:center;color:#6b7280;padding:24px;">Không tìm thấy đuôi tên miền phù hợp.</td></tr>';
        return;
      }
      domainFullTbody.innerHTML = rows
        .map(
          (item) =>
            `<tr data-tld="${item.tld.toLowerCase()}"><td><strong>${item.tld}</strong></td><td>${item.init}</td><td>${item.renew}</td><td><span class="domain-transfer-free">${item.transfer || "Miễn phí"}</span></td></tr>`,
        )
        .join("");
    };

    const setPanelOpen = (open) => {
      domainFullPanel.hidden = !open;
      if (toggleAllDomainsBtn) {
        toggleAllDomainsBtn.setAttribute(
          "aria-expanded",
          open ? "true" : "false",
        );
        toggleAllDomainsBtn.textContent = open
          ? "Thu gọn bảng giá tên miền ↑"
          : "Xem tất cả bảng giá tên miền (41 đuôi) ↓";
      }
      if (open) {
        renderFullDomains();
        domainFullPanel.scrollIntoView({
          behavior: "smooth",
          block: "nearest",
        });
      }
    };

    if (!domainFullPanel.hidden) {
      renderFullDomains();
    }
    if (toggleAllDomainsBtn) {
      toggleAllDomainsBtn.addEventListener("click", () =>
        setPanelOpen(domainFullPanel.hidden),
      );
    }
    if (collapseAllDomainsBtn) {
      collapseAllDomainsBtn.addEventListener("click", () => {
        setPanelOpen(false);
        domainPricingEl?.scrollIntoView({ behavior: "smooth", block: "start" });
      });
    }
    domainGroupBtns.forEach((btn) => {
      btn.addEventListener("click", () => {
        activeGroup = btn.dataset.group || "all";
        domainGroupBtns.forEach((b) => {
          const active = b === btn;
          b.classList.toggle("is-active", active);
          b.setAttribute("aria-selected", active ? "true" : "false");
        });
        renderFullDomains();
      });
    });
    if (tldSearchInput) {
      tldSearchInput.addEventListener("input", renderFullDomains);
    }
  }

  // 11. Sticky Floating Pill Sub-Nav + Sliding Black Pill (Hostinger style)
  const floatingNav = document.getElementById("floating-subnav");
  if (floatingNav) {
    const fnavGlider = floatingNav.querySelector(".fnav-glider");
    const fnavLinks = Array.from(floatingNav.querySelectorAll(".fnav-item"));
    const fnavSections = fnavLinks
      .map((link) => document.getElementById(link.dataset.section))
      .filter(Boolean);

    const moveGlider = (activeLink) => {
      if (!fnavGlider || !activeLink) return;
      const padLeft =
        parseFloat(getComputedStyle(floatingNav).paddingLeft) || 5;
      fnavGlider.style.width = `${activeLink.offsetWidth}px`;
      fnavGlider.style.transform = `translateX(${activeLink.offsetLeft - padLeft}px)`;
    };

    let clickLockTimer = null;

    const setActiveLink = (activeLink) => {
      if (!activeLink) return;
      fnavLinks.forEach((link) => {
        link.classList.toggle("is-active", link === activeLink);
      });
      moveGlider(activeLink);
    };

    const updateFloatingNav = () => {
      if (clickLockTimer) return;
      const triggerViewportY = 240;
      let activeId = fnavSections[0]?.id || "";
      const atBottom =
        window.innerHeight + window.scrollY >=
        document.documentElement.scrollHeight - 40;
      if (atBottom && fnavSections.length) {
        activeId = fnavSections[fnavSections.length - 1].id;
      } else {
        for (const sec of fnavSections) {
          if (sec.getBoundingClientRect().top <= triggerViewportY) {
            activeId = sec.id;
          }
        }
      }
      const activeLink =
        fnavLinks.find((link) => link.dataset.section === activeId) ||
        fnavLinks[0];
      setActiveLink(activeLink);
    };

    fnavLinks.forEach((link) => {
      link.addEventListener("click", () => {
        setActiveLink(link);
        clearTimeout(clickLockTimer);
        clickLockTimer = setTimeout(() => {
          clickLockTimer = null;
          updateFloatingNav();
        }, 750);
      });
    });

    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(updateFloatingNav);
    }

    window.addEventListener("scroll", updateFloatingNav, { passive: true });
    window.addEventListener("resize", updateFloatingNav);
    updateFloatingNav();
  }

  // Back to Top Button
  const backToTopBtn = document.getElementById("back-to-top");
  if (backToTopBtn) {
    const toggleBackToTop = () => {
      backToTopBtn.classList.toggle("is-visible", window.scrollY > 420);
    };
    window.addEventListener("scroll", toggleBackToTop, { passive: true });
    toggleBackToTop();
    backToTopBtn.addEventListener("click", () => {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }

  // Scroll Reveal (crisp fade-up with stagger)
  const prefersReducedMotion =
    window.matchMedia &&
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const revealGroups = [
    ".section-center",
    ".stats-banner-head",
    ".logos-head",
    ".orbit-header",
    ".orbit-stage",
    ".domain-feat-card",
    ".domain-full-panel",
    ".projects-stage",
    ".hosting-matrix-wrap",
    ".tier-card",
    ".svc-bento-card",
    ".process-morph-grid",
    ".stat-col",
    ".sota-gallery-card",
    ".reviews-wall",
    ".cta-strip",
  ];
  const revealTargets = Array.from(
    document.querySelectorAll(revealGroups.join(",")),
  );

  if (revealTargets.length) {
    if (prefersReducedMotion || !("IntersectionObserver" in window)) {
      revealTargets.forEach((el) => el.classList.add("is-revealed"));
    } else {
      // Stagger sibling items inside grids/rows for crisp sequential entrance
      const parentCounters = new WeakMap();
      revealTargets.forEach((el) => {
        const parent = el.parentElement;
        const idx = parent ? parentCounters.get(parent) || 0 : 0;
        if (parent) parentCounters.set(parent, idx + 1);
        const delayMs = Math.min(idx * 70, 280);
        el.style.setProperty("--reveal-delay", `${delayMs}ms`);
        el.classList.add("reveal-up");
      });

      const revealObs = new IntersectionObserver(
        (entries, observer) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add("is-revealed");
            observer.unobserve(entry.target);
          });
        },
        { threshold: 0.08, rootMargin: "0px 0px -36px 0px" },
      );

      revealTargets.forEach((el) => revealObs.observe(el));
    }
  }

  // Footer Scroll Parallax (4 layered waves + SOTA wordmark depth)
  const siteFooter = document.getElementById("site-footer");
  if (siteFooter && !prefersReducedMotion) {
    const wave1 = siteFooter.querySelector(".footer-wave--1");
    const wave2 = siteFooter.querySelector(".footer-wave--2");
    const wave3 = siteFooter.querySelector(".footer-wave--3");
    const wordmark = siteFooter.querySelector(".footer-svg-word");
    let parallaxTicking = false;

    function updateFooterParallax() {
      parallaxTicking = false;
      const rect = siteFooter.getBoundingClientRect();
      const vh = window.innerHeight || 1;
      if (rect.top >= vh || rect.bottom <= 0) return;

      // progress: 0 khi footer mới chạm đáy màn hình -> 1 khi cuộn hết xuống đáy trang
      const progress = Math.max(
        0,
        Math.min(1, (vh - rect.top) / (rect.height + 40)),
      );
      const offset = 1 - progress;

      if (wave1)
        wave1.style.setProperty("--py", `${(offset * 46).toFixed(1)}px`);
      if (wordmark)
        wordmark.style.setProperty("--py", `${(offset * 78).toFixed(1)}px`);
      if (wave2)
        wave2.style.setProperty("--py", `${(offset * 24).toFixed(1)}px`);
      if (wave3)
        wave3.style.setProperty("--py", `${(offset * 10).toFixed(1)}px`);
    }

    window.addEventListener(
      "scroll",
      () => {
        if (!parallaxTicking) {
          parallaxTicking = true;
          requestAnimationFrame(updateFooterParallax);
        }
      },
      { passive: true },
    );
    updateFooterParallax();
  }

  // Carousel 6 thẻ tên miền nổi bật trên Mobile (scroll-snap + dots)
  const featGrid = document.querySelector(".domain-featured-grid");
  const featDotsWrap = document.getElementById("domain-feat-dots");
  if (featGrid && featDotsWrap) {
    const featCards = Array.from(
      featGrid.querySelectorAll(".domain-feat-card"),
    );
    const dots = featCards.map((_, i) => {
      const dot = document.createElement("button");
      dot.type = "button";
      dot.className = `domain-feat-dot${i === 0 ? " is-active" : ""}`;
      dot.setAttribute("aria-label", `Xem thẻ tên miền ${i + 1}`);
      dot.addEventListener("click", () => {
        featCards[i].scrollIntoView({
          behavior: "smooth",
          inline: "center",
          block: "nearest",
        });
      });
      featDotsWrap.appendChild(dot);
      return dot;
    });

    let featScrollRaf = false;
    featGrid.addEventListener(
      "scroll",
      () => {
        if (featScrollRaf) return;
        featScrollRaf = true;
        requestAnimationFrame(() => {
          featScrollRaf = false;
          const center = featGrid.scrollLeft + featGrid.clientWidth / 2;
          let closestIdx = 0;
          let minDist = Infinity;
          featCards.forEach((card, i) => {
            const cardCenter = card.offsetLeft + card.offsetWidth / 2;
            const dist = Math.abs(cardCenter - center);
            if (dist < minDist) {
              minDist = dist;
              closestIdx = i;
            }
          });
          dots.forEach((d, i) =>
            d.classList.toggle("is-active", i === closestIdx),
          );
        });
      },
      { passive: true },
    );
  }

  // Product Detail Tabs & Gallery Switcher
  const proTabTriggers = Array.from(document.querySelectorAll(".ul-tabs-pro-detail li[data-tabs]"));
  if (proTabTriggers.length) {
    const activateProTab = (tab) => {
      const targetCls = tab.dataset.tabs;
      proTabTriggers.forEach((t) => {
        t.classList.toggle("active", t === tab);
        t.setAttribute("aria-selected", t === tab ? "true" : "false");
      });
      document.querySelectorAll(".content-tabs-pro-detail").forEach((panel) => {
        panel.classList.toggle("active", panel.classList.contains(targetCls));
      });
    };

    proTabTriggers.forEach((tab, idx) => {
      tab.addEventListener("click", () => activateProTab(tab));
      tab.addEventListener("keydown", (e) => {
        if (e.key === "Enter" || e.key === " ") {
          e.preventDefault();
          activateProTab(tab);
        } else if (e.key === "ArrowRight" || e.key === "ArrowLeft") {
          e.preventDefault();
          const dir = e.key === "ArrowRight" ? 1 : -1;
          const next = proTabTriggers[(idx + dir + proTabTriggers.length) % proTabTriggers.length];
          next.focus();
          activateProTab(next);
        }
      });
    });
  }

  const proThumbBtns = document.querySelectorAll(".thumb-pro-detail[data-src]");
  const proMainImg = document.querySelector("#Zoom-1 img");
  const proMainLink = document.getElementById("Zoom-1");
  if (proThumbBtns.length && proMainImg) {
    proThumbBtns.forEach((btn) => {
      btn.addEventListener("click", () => {
        const nextSrc = btn.dataset.src;
        if (!nextSrc) return;
        proMainImg.src = nextSrc;
        proMainImg.style.display = "block";
        if (proMainImg.nextElementSibling) proMainImg.nextElementSibling.style.display = "none";
        if (proMainLink) proMainLink.href = nextSrc;
        proThumbBtns.forEach((b) => b.classList.toggle("is-active", b === btn));
      });
    });
  }

  // Partners Overflow Modal (filter & live search when > orbit cap)
  const partnersModal = document.getElementById("partners-modal");
  const openPartnersBtn = document.getElementById("open-partners-modal");
  const closePartnersBtn = document.getElementById("close-partners-modal");
  const partnersBackdrop = document.getElementById("partners-modal-backdrop");
  if (partnersModal && openPartnersBtn) {
    const partnerSearch = document.getElementById("partners-modal-search");
    const partnerTabs = Array.from(
      partnersModal.querySelectorAll("[data-partner-filter]"),
    );
    const partnerCards = Array.from(
      partnersModal.querySelectorAll(".partner-grid-card"),
    );
    const partnerEmpty = document.getElementById("partners-modal-empty");
    let activeGroup = "all";

    const normalizeSearch = (str) =>
      (str || "")
        .toLowerCase()
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .replace(/\u0111/g, "d")
        .trim();

    const cardSearchIndex = partnerCards.map((card) => ({
      el: card,
      group: card.dataset.partnerGroup || "all",
      text: normalizeSearch(card.dataset.partnerName || card.textContent),
    }));

    const filterPartnerCards = () => {
      const q = normalizeSearch(partnerSearch ? partnerSearch.value : "");
      let visibleCount = 0;
      cardSearchIndex.forEach((item) => {
        const matchGroup = activeGroup === "all" || item.group === activeGroup;
        const matchQuery = !q || item.text.includes(q);
        const show = matchGroup && matchQuery;
        item.el.hidden = !show;
        if (show) visibleCount++;
      });
      if (partnerEmpty) partnerEmpty.hidden = visibleCount > 0;
    };

    const openPartnersModal = () => {
      partnersModal.removeAttribute("hidden");
      document.body.style.overflow = "hidden";
      setTimeout(() => partnerSearch?.focus(), 60);
    };
    const closePartnersModal = () => {
      partnersModal.setAttribute("hidden", "");
      document.body.style.overflow = "";
    };

    openPartnersBtn.addEventListener("click", openPartnersModal);
    if (closePartnersBtn)
      closePartnersBtn.addEventListener("click", closePartnersModal);
    if (partnersBackdrop)
      partnersBackdrop.addEventListener("click", closePartnersModal);
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && !partnersModal.hasAttribute("hidden")) {
        closePartnersModal();
      }
    });
    partnerTabs.forEach((tab) => {
      tab.addEventListener("click", () => {
        activeGroup = tab.dataset.partnerFilter || "all";
        partnerTabs.forEach((t) => {
          const isAct = t === tab;
          t.classList.toggle("is-active", isAct);
          t.setAttribute("aria-selected", isAct ? "true" : "false");
        });
        filterPartnerCards();
      });
    });
    if (partnerSearch) {
      partnerSearch.addEventListener("input", filterPartnerCards);
    }
  }
});
