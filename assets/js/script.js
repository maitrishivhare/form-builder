function addField() {

    let html = `
    <div class="field">
        <input class="label" placeholder="Field Label">

        <select class="type">
            <option value="text">Text</option>
            <option value="number">Number</option>
            <option value="dropdown">Dropdown</option>
            <option value="checkbox">Checkbox</option>
        </select>

        <input class="options" placeholder="Options (comma separated)">

        <label>
            <input type="checkbox" class="required"> Required
        </label>
    </div>
    `;

    document.getElementById("fields").insertAdjacentHTML("beforeend", html);
}

document.getElementById("formBuilder").addEventListener("submit", function(){

    let fields = [];

    document.querySelectorAll(".field").forEach(f => {

        fields.push({
            label: f.querySelector(".label").value,
            type: f.querySelector(".type").value,
            options: f.querySelector(".options").value.split(","),
            required: f.querySelector(".required").checked
        });

    });

    document.getElementById("structure_json").value = JSON.stringify(fields);
});