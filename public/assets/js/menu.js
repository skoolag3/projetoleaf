const btnToggle = document.getElementById("btn-menu");
const menu = document.getElementById("menuLateral");
const iconMenu = document.getElementById("icon-menu");

btnToggle.addEventListener("click", () => {
  if (window.innerWidth <= 768) {
    menu.classList.toggle("ativo");
  } else {
    menu.classList.toggle("fechado");
    
	if (menu.classList.contains("fechado")) {
	    iconMenu.className = "";
	} else {
	    iconMenu.className = "fas fa-chevron-down dropdown-arrow";
	}
  }
});

document.addEventListener("click", (e) => {
  if (window.innerWidth <= 768) {
    if (!menu.contains(e.target) && menu.classList.contains("ativo")) {
      menu.classList.remove("ativo");
    }
  }
});

const dropdownToggle = document.querySelector(".dropdown-toggle");
const dropdown = document.querySelector(".dropdown");

dropdownToggle.addEventListener("click", (e) => {
  e.preventDefault();
  dropdown.classList.toggle("active");
});

document.getElementById('conteudo').src = '';
