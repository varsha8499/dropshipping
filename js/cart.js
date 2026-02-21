/* =====================================
   Cart Management - cart.js
===================================== */

document.addEventListener("DOMContentLoaded", function () {

    updateTotal();

    /* ===== REMOVE ITEM ===== */
    const removeButtons = document.querySelectorAll(".remove-btn");

    removeButtons.forEach(button => {
        button.addEventListener("click", function () {
            if (confirm("Remove this item from cart?")) {
                this.closest("tr").remove();
                updateTotal();
            }
        });
    });

});


/* ===== UPDATE TOTAL PRICE ===== */
function updateTotal() {

    let total = 0;

    const rows = document.querySelectorAll(".cart-table tbody tr");

    rows.forEach(row => {

        const priceText = row.cells[1].innerText.replace("₹", "");
        const qtyText = row.cells[2].innerText;

        const price = parseInt(priceText);
        const qty = parseInt(qtyText);

        const rowTotal = price * qty;

        row.cells[3].innerText = "₹" + rowTotal;

        total += rowTotal;
    });

    const totalBox = document.querySelector(".cart-total h3");

    if (totalBox) {
        totalBox.innerText = "Total Amount: ₹" + total;
    }
}


/* ===== CHANGE QUANTITY (OPTIONAL FUNCTION) ===== */
function changeQuantity(button, change) {

    const row = button.closest("tr");
    const qtyCell = row.cells[2];

    let qty = parseInt(qtyCell.innerText);
    qty += change;

    if (qty < 1) qty = 1;

    qtyCell.innerText = qty;

    updateTotal();
}
