function loadInventory() {
    fetch("inventory.php")
        .then(function (response) {
            return response.text();
        })
        .then(function (data) {
            document.getElementById("inventoryTable").innerHTML = data;
        })
        .catch(function () {
            console.log("Could not refresh inventory");
        });
}

document.getElementById("refreshBtn").addEventListener("click", function () {
    loadInventory();
});

setInterval(loadInventory, 5000);
