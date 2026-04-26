document.addEventListener("DOMContentLoaded", () => {
    // Toggle sidebar
    const sidebarToggle = document.getElementById("sidebar-toggle")
    const sidebar = document.querySelector(".sidebar")
    const mainContent = document.querySelector(".main-content")

    if (sidebarToggle) {
        sidebarToggle.addEventListener("click", () => {
            sidebar.classList.toggle("show")
        })
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener("click", (event) => {
        const isClickInsideSidebar = sidebar.contains(event.target)
        const isClickOnToggle = sidebarToggle.contains(event.target)

        if (!isClickInsideSidebar && !isClickOnToggle && sidebar.classList.contains("show")) {
            sidebar.classList.remove("show")
        }
    })

    // Auto-close alerts after 5 seconds
    const alerts = document.querySelectorAll(".alert")
    alerts.forEach((alert) => {
        setTimeout(() => {
            const closeButton = alert.querySelector(".btn-close")
            if (closeButton) {
                closeButton.click()
            }
        }, 5000)
    })

    // Handle view question modal
    const viewQuestionButtons = document.querySelectorAll(".view-question-btn")
    if (viewQuestionButtons.length > 0) {
        viewQuestionButtons.forEach((button) => {
            button.addEventListener("click", function() {
                const questionId = this.getAttribute("data-id")
                const loadingElement = document.querySelector("#viewQuestionModal .text-center")
                const detailsElement = document.getElementById("question-details")

                // Show loading, hide details
                loadingElement.style.display = "block"
                detailsElement.style.display = "none"

                // Fetch question details
                fetch(`get_question.php?id=${questionId}`)
                    .then((response) => response.json())
                    .then((data) => {
                        if (data.success) {
                            const question = data.question

                            // Fill in the details
                            document.getElementById("view-question-text").textContent = question.question
                            document.getElementById("view-category").textContent =
                                question.category.charAt(0).toUpperCase() + question.category.slice(1)

                            // Set difficulty with badge
                            const difficultyElement = document.getElementById("view-difficulty")
                            let badgeClass = ""
                            switch (question.difficulty) {
                                case "facile":
                                    badgeClass = "bg-success"
                                    break
                                case "moyen":
                                    badgeClass = "bg-warning text-dark"
                                    break
                                case "difficile":
                                    badgeClass = "bg-danger"
                                    break
                            }
                            difficultyElement.innerHTML = `<span class="badge ${badgeClass}">${question.difficulty.charAt(0).toUpperCase() + question.difficulty.slice(1)}</span>`

                            // Fill in options
                            const optionsContainer = document.getElementById("view-options")
                            optionsContainer.innerHTML = ""

                            question.options.forEach((option) => {
                                const optionElement = document.createElement("div")
                                optionElement.className = `list-group-item ${option.is_correct == 1 ? "list-group-item-success" : ""}`

                                const optionContent = document.createElement("div")
                                optionContent.className = "d-flex justify-content-between align-items-center"

                                const optionText = document.createElement("span")
                                optionText.textContent = option.option_text

                                const optionBadge = document.createElement("span")
                                if (option.is_correct == 1) {
                                    optionBadge.className = "badge bg-success"
                                    optionBadge.innerHTML = '<i class="fas fa-check"></i> Correcte'
                                } else {
                                    optionBadge.className = "badge bg-secondary"
                                    optionBadge.innerHTML = '<i class="fas fa-times"></i> Incorrecte'
                                }

                                optionContent.appendChild(optionText)
                                optionContent.appendChild(optionBadge)
                                optionElement.appendChild(optionContent)
                                optionsContainer.appendChild(optionElement)
                            })

                            // Set up edit button
                            document.getElementById("edit-from-view").setAttribute("data-id", questionId)

                            // Hide loading, show details
                            loadingElement.style.display = "none"
                            detailsElement.style.display = "block"
                        } else {
                            alert("Erreur: " + data.message)
                        }
                    })
                    .catch((error) => {
                        console.error("Error:", error)
                        alert("Une erreur est survenue lors de la récupération des détails de la question.")
                    })
            })
        })
    }

    // Handle edit from view button
    const editFromViewButton = document.getElementById("edit-from-view")
    if (editFromViewButton) {
        editFromViewButton.addEventListener("click", function() {
            const questionId = this.getAttribute("data-id")

            // Close view modal
            const viewModalElement = document.getElementById("viewQuestionModal")
            const viewModal = bootstrap.Modal.getInstance(viewModalElement)
            viewModal.hide()

            // Find and click the edit button for this question
            const editButton = document.querySelector(`.edit-question-btn[data-id="${questionId}"]`)
            if (editButton) {
                editButton.click()
            }
        })
    }

    // Handle edit question modal
    const editQuestionButtons = document.querySelectorAll(".edit-question-btn")
    if (editQuestionButtons.length > 0) {
        editQuestionButtons.forEach((button) => {
            button.addEventListener("click", function() {
                const questionId = this.getAttribute("data-id")
                const loadingElement = document.getElementById("edit-loading")
                const formElement = document.getElementById("edit-question-form")

                // Show loading, hide form
                loadingElement.style.display = "block"
                formElement.style.display = "none"

                // Fetch question details
                fetch(`get_question.php?id=${questionId}`)
                    .then((response) => response.json())
                    .then((data) => {
                        if (data.success) {
                            const question = data.question

                            // Fill in the form
                            document.getElementById("edit_id").value = question.id
                            document.getElementById("edit_question").value = question.question
                            document.getElementById("edit_category").value = question.category
                            document.getElementById("edit_difficulty").value = question.difficulty

                            // Fill in options
                            const optionsContainer = document.getElementById("edit-options-container")
                            optionsContainer.innerHTML = ""

                            question.options.forEach((option, index) => {
                                const optionElement = document.createElement("div")
                                optionElement.className = "option-item mb-2"
                                optionElement.innerHTML = `
                                      <div class="input-group">
                                          <div class="input-group-text">
                                              <input type="checkbox" name="options[${index}][is_correct]" value="1" aria-label="Option correcte" ${option.is_correct == 1 ? "checked" : ""}>
                                          </div>
                                          <input type="text" class="form-control" name="options[${index}][text]" value="${option.option_text}" placeholder="Option ${index + 1}" required>
                                          <button type="button" class="btn btn-outline-danger edit-remove-option" ${question.options.length <= 2 ? "disabled" : ""}>
                                              <i class="fas fa-times"></i>
                                          </button>
                                      </div>
                                  `
                                optionsContainer.appendChild(optionElement)
                            })

                            // Update option count for the edit form
                            window.editOptionCount = question.options.length

                            // Hide loading, show form
                            loadingElement.style.display = "none"
                            formElement.style.display = "block"
                        } else {
                            alert("Erreur: " + data.message)
                        }
                    })
                    .catch((error) => {
                        console.error("Error:", error)
                        alert("Une erreur est survenue lors de la récupération des détails de la question.")
                    })
            })
        })
    }

    // Handle edit submit button
    const editSubmitButton = document.getElementById("edit-submit-btn")
    if (editSubmitButton) {
        editSubmitButton.addEventListener("click", () => {
            document.getElementById("edit-question-form").submit()
        })
    }

    // Handle delete question modal
    const deleteQuestionButtons = document.querySelectorAll(".delete-question-btn")
    if (deleteQuestionButtons.length > 0) {
        deleteQuestionButtons.forEach((button) => {
            button.addEventListener("click", function() {
                const questionId = this.getAttribute("data-id")
                const questionText = this.getAttribute("data-question")

                document.getElementById("delete_id").value = questionId
                document.getElementById("delete_question").textContent = questionText
            })
        })
    }

    // Initialize Bootstrap Modals (if not already initialized)
    var myModalEl = document.getElementById("viewQuestionModal")
    if (myModalEl) {
        var modal = new bootstrap.Modal(myModalEl)
    }

    var myModalEl2 = document.getElementById("editQuestionModal")
    if (myModalEl2) {
        var modal2 = new bootstrap.Modal(myModalEl2)
    }

    var myModalEl3 = document.getElementById("deleteQuestionModal")
    if (myModalEl3) {
        var modal3 = new bootstrap.Modal(myModalEl3)
    }
})