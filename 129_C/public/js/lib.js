const $ = e => document.querySelector(e)
     const $$ = e => [...document.querySelectorAll(e)]
     const newEl = (e, t) => Object.assign(document.createElement(e), t)

     function openModal(element) {
         $(`.${element}`).classList.add("active")
     }

     function closeModal(element) {
         $(`.${element}`).classList.remove("active")
     }

     function textLength(value) {
         $(".text-length").textContent = value.length
     }