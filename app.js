// Confirm before issuing a book
function confirmIssue() {
    return confirm("Issue this book?");
}

// Confirm before returning
function confirmReturn() {
    return confirm("Return this book?");
}

// Live search (minimal)
function searchBooks() {
    let input = document.getElementById("search");
    if (!input) return;

    let filter = input.value.toLowerCase();
    let rows = document.querySelectorAll("table tr");

    rows.forEach((row, index) => {
        if (index === 0) return; // skip header
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
}