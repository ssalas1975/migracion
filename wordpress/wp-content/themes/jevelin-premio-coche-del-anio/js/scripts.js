jQuery(document).ready(function ($) {
    "use strict";

    /* Write your custom JS below */
    const containers = document.querySelectorAll(".voc-top100-container");

  containers.forEach(container => {

        const grid = container.querySelector(".voc-top100-grid");
        const buscador = container.querySelector(".voc-top100-buscador");
        const btnClear = container.querySelector(".voc-top100-btn-clear");
        const sortBtns = container.querySelectorAll(".voc-top100-btn-sort");
        const resultsInfo = container.querySelector(".voc-top100-results-info");
        const resultsCount = container.querySelector(".voc-top100-results-count");

        // 1. Obtener datos de los candidatos
        const candidates = JSON.parse(grid.getAttribute("data-candidates") || "[]");
        const badgeUrl = grid.getAttribute("data-badge-url");

        function getAllCards() {
            return Array.from(grid.querySelectorAll(".voc-top100-card"));
        }

        // 2. Renderizar el Grid dinámicamente (Estructura de listado3.html)
    function renderGrid() {
            grid.innerHTML = "";
            candidates.forEach(c => {
              let htmlButton = "";


                if (c.data_candidate) {
                    let data_candidate = c.data_candidate;
                    let data_contest = c.data_contest;
                    htmlButton = `
                    <div class="sh-button sh-button-medium vote-button loading" data-contest="${c.data_contest}" data-candidate="${c.data_candidate}">
                        <span class="sh-button-text vote-button-text"></span>
                    </div>
                    `;
                }

                let cardHTML = '';
                if (c.historico == '0') {
                  cardHTML = `
                    <div class="voc-top100-card" data-name="${c.titulo}">
                        <div class="voc-top100-image-box">
                            <img src="${c.foto}" alt="${c.titulo}" class="voc-top100-card-img" decoding="async" width="220" height="220">
                        </div>
                        <div class="voc-info-content">
                        <h3 class="voc-top100-info-year">${c.winneryear}</h3>
                        <h3 class="voc-top100-info-name">${c.titulo}</h3>
                        <p class="voc-top100-info-role">${c.subtitle}</p>
                        <p class="btn-historico" data-title="${c.titulo}" data-content="${c.descripcion}" data-winneryear="${c.winneryear}" data-image="${c.foto}"">Ver ficha técnica</p>
                        </div>
                    </div>
                    <div class="popup-overlay-historico" id="popuphistorico">
                        <div class="popup-content-historico">
                            <span class="close-btn-historico">&times;</span>
                            <img src="" alt="" class="voc-top100-card-img fotocontentpopup" decoding="async" width="220" height="220">
                            <h2 class="aniocontentpopup"></h2>
                            <h2 class="titlecontentpopup"></h2>
                            <span class="datacontentpopup"></span>
                        </div>
                    </div>
                `;
                } else {
                  cardHTML = `
                    <div class="voc-top100-card" data-name="${c.nombre}">
                        <div class="voc-top100-image-box">
                            <img src="${c.foto}" alt="${c.nombre}" class="voc-top100-card-img" decoding="async" width="220" height="220">
                        </div>
                        <div class="voc-info-content">
                        <h3 class="voc-top100-info-name">${c.nombre}</h3>
                        ${c.concurso == 'candidatos' ? "" : `<p class="voc-top100-info-role">${c.subtitle}</p>`}
                        ${c.concurso == 'candidatos' ? `<div class="voc-info-content-vote"><p class="voc-top100-info-company"><a href="${c.link}">Ficha técnica</a>${htmlButton}</p></div>` : `<p class="voc-top100-info-company"><a href="${c.link}">Ver ficha técnica</a></p>`}
                        </div>
                    </div>
                `;
                }

                grid.innerHTML += cardHTML;
            });


              if (candidates[0].historico == '0') {
                    const popup = document.getElementById('popuphistorico');
                    const buttons = document.querySelectorAll('.btn-historico');
                    buttons.forEach(btn => {
                      btn.addEventListener("click", function () {
                        popup.classList.add('active');
                        document.querySelector('.titlecontentpopup').innerHTML = btn.dataset.title;
                        document.querySelector('.datacontentpopup').innerHTML = btn.dataset.content;
                        document.querySelector('.aniocontentpopup').innerHTML = btn.dataset.winneryear;
                        document.querySelector('.fotocontentpopup').src = btn.dataset.image;
                        document.querySelector('.fotocontentpopup').alt = btn.dataset.title;

                      });
                    });

                    const closeButton = document.querySelector('.close-btn-historico');
                    closeButton.addEventListener("click", function () {
                      popup.classList.remove('active');
                    });
              }

            // Inicializar Scroll Reveal después de renderizar
            initScrollReveal();
          injectAds();
        }



        // 3. Lógica de Scroll Reveal (IntersectionObserver)
        const observerOptions = {
            root: null,
            rootMargin: "0px 0px -50px 0px",
            threshold: 0.1,
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("visible");
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        function initScrollReveal() {
            const allCards = getAllCards();
            allCards.forEach((card) => {
                if (!card.classList.contains("hidden") && !card.classList.contains("visible")) {
                    observer.observe(card);
                }
            });
        }

        // Publicidad
        function injectAds() {
            const existingAds = grid.querySelectorAll(".voc-top100-ad-banner");
            existingAds.forEach(ad => ad.remove());

            const adsData = container.querySelector(".voc-top100-ads-data");
            if (!adsData) return;

            const freqStr = adsData.getAttribute("data-frequency");
            const freq = parseInt(freqStr, 10);
            if (isNaN(freq) || freq <= 0) return;

            const availableAds = Array.from(adsData.querySelectorAll('.voc-top100-ad-content'));
            let validAds = [];
            availableAds.forEach(ad => {
                if (ad.innerHTML.trim() !== "") {
                    validAds.push(ad);
                }
            });
            if (validAds.length === 0) return;

            const visibleCards = getAllCards().filter(card => !card.classList.contains('hidden'));
            if (visibleCards.length === 0) return;

            const style = getComputedStyle(grid);
            const gridTemplate = style.getPropertyValue('grid-template-columns');
            let columns = 1;
            if (gridTemplate && gridTemplate !== 'none') {
                columns = gridTemplate.split(' ').length;
            }
            const interval = freq * columns;
            let adIndex = 0;

            for (let i = interval; i <= visibleCards.length; i += interval) {
                const cardBeforeAd = visibleCards[i - 1];
                const adBanner = document.createElement('div');
                adBanner.className = 'voc-top100-ad-banner';
                adBanner.style.gridColumn = '1 / -1';
                adBanner.style.width = '100%';
                adBanner.style.display = 'block';
                adBanner.style.marginBottom = '20px';

                const adContent = validAds[adIndex % validAds.length];
                adBanner.innerHTML = adContent.innerHTML;
                cardBeforeAd.parentNode.insertBefore(adBanner, cardBeforeAd.nextSibling);

                adIndex++;
            }
        }

        // Ordenar A-Z por apellido (luego nombre) en la carga inicial
        candidates.sort((a, b) => {
            const lastA = (a.apellidos || "").toLowerCase();
            const lastB = (b.apellidos || "").toLowerCase();
            const firstA = (a.nombre || "").toLowerCase();
            const firstB = (b.nombre || "").toLowerCase();
            let res = lastA.localeCompare(lastB, 'es', { sensitivity: 'base' });
            if (res === 0) res = firstA.localeCompare(firstB, 'es', { sensitivity: 'base' });
            return res;
        });

        // Ejecutar el renderizado inicial
    renderGrid();


        container.classList.remove("is-loading");

        // 4. Lógica de filtrado (buscador + rango de letras)
        let rangoActivo = null; // null = todos, "am" = A-M, "nz" = N-Z

        function enRango(card) {
            if (!rangoActivo) return true;
            // Quita tildes para que "Á" cuente como "A" y "Ñ" como "N"
            const inicial = (card.getAttribute("data-name") || "")
                .normalize("NFD").replace(/[̀-ͯ]/g, "")
                .charAt(0).toUpperCase();
            const esAM = inicial <= "M";
            return rangoActivo === "am" ? esAM : !esAM;
        }

        function filtrar() {
            let filtro = buscador ? buscador.value.trim().toLowerCase() : "";

            if (filtro.length > 0 && filtro.length < 3) {
                filtro = "";
            }

            let visibleCount = 0;

            getAllCards().forEach((card) => {
                const texto = card.innerText.toLowerCase();
                if (texto.includes(filtro) && enRango(card)) {
                    card.classList.remove("hidden");
                    observer.observe(card);
                    visibleCount++;
                } else {
                    card.classList.add("hidden");
                    card.classList.remove("visible");
                }
            });

            if (resultsInfo && resultsCount) {
                if (filtro !== "" || rangoActivo) {
                    resultsCount.textContent = visibleCount;
                    resultsInfo.style.display = "block";
                } else {
                    resultsInfo.style.display = "none";
                }
            }

            injectAds();
        }

        if (buscador) {
            buscador.addEventListener("input", filtrar);
        }

        if (btnClear) {
            btnClear.addEventListener("click", () => {
                buscador.value = "";
                filtrar();
            });
        }

        // 5. Botones de rango A-M / N-Z
        const rangos = [
            { key: "am", label: "A - M" },
            { key: "nz", label: "N - Z" },
        ];
        sortBtns.forEach((btn, i) => {
            if (!rangos[i]) return;
            btn.setAttribute("data-sort", rangos[i].key);
            btn.textContent = rangos[i].label;
            btn.classList.remove("active");
        });

        sortBtns.forEach(btn => {
            btn.addEventListener("click", () => {
                const rango = btn.getAttribute("data-sort");
                rangoActivo = (rangoActivo === rango) ? null : rango;

                sortBtns.forEach(b => {
                    b.classList.toggle("active", b.getAttribute("data-sort") === rangoActivo);
                });

                filtrar();
            });
        });
    });


});
