(() => {
  const demarrer = () => {
    const sections = document.querySelectorAll(".section");
    const navLinks = document.querySelectorAll(".nav-link1");
    const navLinks2 = document.querySelectorAll(".nav-link-2");
    const upperLi = document.querySelector("#parent_li");


    
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    let id = entry.target.getAttribute("id");

                    // Gestion des navLinks
                    navLinks.forEach((link) => {
                        let parentLi = link.closest("li");
                        if (parentLi) {
                            parentLi.classList.remove("opacity-100");
                            let div = parentLi.querySelector("div");
                            if (div) {
                                div.classList.remove("w-10", "xl:w-12");
                            }
                        }
                        if (link.getAttribute("href").includes(id)) {
                            if (parentLi) {
                                parentLi.classList.add("opacity-100");
                                let div = parentLi.querySelector("div");
                                if (div) {
                                    div.classList.add("w-10", "xl:w-12");
                                }
                            }
                        }
                    });

                    // Gestion des navLinks2
                    upperLi.classList.remove("opacity-100");
                    let upperDiv = upperLi.querySelector("div")?.querySelector("div");
                    if (upperDiv) {
                        upperDiv.classList.remove("w-10", "xl:w-12");
                    }
                    navLinks2.forEach((link) => {
                        let parentLi = link.closest("li");
                    
                        if (link.getAttribute("href").includes(id)) {
                            if (parentLi) {
                                parentLi.classList.add("opacity-100");
                                let div = parentLi.querySelector("div");
                                if (div) {
                                    div.classList.add("w-5", "xl:w-6");
                                }
                            }
                    
                            // Gestion du li au-dessus du ul
                            if (upperLi && upperLi.contains(parentLi)) {
                                upperLi.classList.add("opacity-100");
                                let upperDiv = upperLi.querySelector("div")?.querySelector("div");
                                if (upperDiv) {
                                    upperDiv.classList.add("w-10", "xl:w-12");
                                }
                            }
                        } else if (parentLi) {
                            parentLi.classList.remove("opacity-100");
                            let div = parentLi.querySelector("div");
                            if (div) {
                                div.classList.remove("w-5", "xl:w-6");
                            }
                        }
                    });
                }
            });
        },
        {
            root: null,
            // Section active : celle qui passe à 40 % de la hauteur de la fenêtre
            rootMargin: "-40% 0px -60% 0px",
            threshold: 0,
        }
    );

    sections.forEach((section) => {
        observer.observe(section);
    });

    window.vieDePage?.signal.addEventListener("abort", () => observer.disconnect());
  };
  // Relancé par navigation.js : le document est alors déjà chargé
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", demarrer);
  else demarrer();
})();
