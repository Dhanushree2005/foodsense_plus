document.addEventListener("DOMContentLoaded", function () {

    const scanBtn = document.getElementById("scanBtn");

    if (scanBtn) {
        scanBtn.addEventListener("click", function () {
            alert("📷 QR Scanner Started!\nScan food QR code");
            window.location.href = "scan_result.php?food=sample";
        });
    }

});
