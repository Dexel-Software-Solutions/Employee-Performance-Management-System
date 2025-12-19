document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("createTaskForm");

    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const formData = {
            taskName: document.getElementById("taskName").value.trim(),
            kpiCategory: document.getElementById("kpiCategory").value,
            taskDescription: document.getElementById("taskDescription").value.trim(),
            assigned_by_user_id: 22, // TODO: replace with session user id ****************************
            priority: "Medium",
            status: 1

            // due_date: "2025-12-31",
        };

        try {
            const res = await fetch("employee-create-task-process.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(formData)
            });

            const data = await res.json();

            if (data.success) {
                alert(data.message || "✅ Task created successfully!");
                form.reset();
            } else {
                alert("❌ " + (data.message || "Something went wrong."));
            }
        } catch (err) {
            console.error("Error:", err);
            alert("⚠️ Network or server error.");
        }
    });
});

// This file is no longer needed as we've implemented the functionality directly in employee-create-task.php
// Keeping it for backward compatibility
