document.getElementById("gbvForm").addEventListener("submit", function(e) {
    e.preventDefault(); // stop page reload

    let formData = new FormData(this);

    fetch("submit_incident.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {

        // popup message
        alert("✅ Report submitted successfully. Thank you for speaking up.");

        // reset form
        document.getElementById("gbvForm").reset();

    })
    .catch(error => {
        alert("❌ Error submitting report. Please try again.");
        console.error(error);
    });
});
