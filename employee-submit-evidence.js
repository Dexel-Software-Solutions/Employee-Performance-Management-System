document.getElementById("evidenceForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const urlParams = new URLSearchParams(window.location.search);
    const task_id = urlParams.get("task_id");
    const formData = new FormData();
    formData.append("task_id", 1); // set dynamically if needed
    formData.append("user_id", 2); // set dynamically if needed
    formData.append("evidence_type", "document");
    formData.append("description", "Proof of task completion");

    const fileInput = document.getElementById("fileInput");
    if (fileInput.files.length === 0) {
        alert("Please select at least one file.");
        return;
    }
    formData.append("evidence_file", fileInput.files[0]);

    fetch("employee-submit-evidence-process.php", {
        method: "POST",
        body: formData
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
            } else {
                alert("❌ " + data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert("Something went wrong!");
        });
});
