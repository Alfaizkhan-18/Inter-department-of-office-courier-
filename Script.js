
function validateForm() {

    var title = document.getElementById("title").value.trim();

    var from = document.getElementById("from").value;

    var to = document.getElementById("to").value;

    if (title === "") {
        alert("Please enter a title.");
        return false;
    }

    if (from === to) {
        alert("Sender and receiver department must be different.");
        return false;
    }

    return true;
}

function filterTable() {

    var q = document.getElementById("search").value.toLowerCase();

    var rows = document.getElementById("tbl").getElementsByTagName("tr");

    for (var i = 1; i < rows.length; i++) {

        rows[i].style.display =
            rows[i].innerText.toLowerCase().indexOf(q) > -1 ? "" : "none";
    }
}
