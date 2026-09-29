let button = document.querySelector("button")
let input = document.querySelector("input")
let list = document.querySelector("ul")

button.addEventListener("click", function() {
    let text = input.value
    if(text === "") return

    let listItem = document.createElement("li")
    listItem.innerText = text

    list.appendChild(listItem)
    input.value = ""
})