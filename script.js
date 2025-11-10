const imagens = [
  "img1.jpg",  // Exemplos de imagens da Baixada Santista
  "img2.jpg",
  "img3.jpg",
  "img4.jpg",
  "img5.jpg",
  "img6.jpg",
  "img7.jpg",
  "img8.jpg"
];

const frases = [
  "O que levar na mala",
  "Como chegar e circular",
  "Dicas para aproveitar as praias",
  "Gastronomia local",
  "O que comprar",
  "Eventos e Cultura",
  "Segurança e Saúde",
  "Turismo Consciente"
];

let index = 0;

const imgEl = document.getElementById("slide-img");
const txtEl = document.getElementById("slide-text");
const dots = document.querySelectorAll(".dot");

function mostrarSlide(i) {
  index = i % imagens.length;
  imgEl.src = imagens[index];
  txtEl.textContent = frases[index];

  dots.forEach((dot, idx) => {
    dot.classList.toggle("active", idx === index);
  });
}

function proximoSlide() {
  mostrarSlide(index + 1);
}

setInterval(proximoSlide, 3000);
mostrarSlide(0);