document.addEventListener("DOMContentLoaded", function () {

    // PREVENT DUPLICATE INITIALIZATION

    if (window.chordlineGalleryInitialized) return;

    window.chordlineGalleryInitialized = true;


    // ====================================
    // DOM ELEMENTS
    // ====================================

    const fileInput = document.getElementById(
        "gallery-images"
    );

    const uploadZone = document.getElementById(
        "gallery-upload-zone"
    );

    const previewContainer = document.getElementById(
        "gallery-preview"
    );

    const fileMessage = document.getElementById(
        "gallery-file-message"
    );

    const uploadForm = document.getElementById(
        "gallery-upload-form"
    );

    const submitButton = document.getElementById(
        "gallery-submit-btn"
    );

    const maxFileSize = 10 * 1024 * 1024;

    const allowedTypes = [
        "image/jpeg",
        "image/png",
        "image/webp"
    ];

    let selectedFiles = [];

    let previewURLs = [];

    const canManageFiles =
        typeof DataTransfer === "function";


    // ====================================
    // FILE MESSAGE
    // ====================================

    function showMessage(message, invalid = false) {

        if (!fileMessage) return;

        fileMessage.textContent = message;

        fileMessage.classList.toggle(
            "ga-invalid",
            invalid
        );
    }


    // ====================================
    // VALIDATE SELECTED FILES
    // ====================================

    function validateFiles(files) {

        const maxFiles = fileInput.multiple ? 10 : 1;

        if (files.length > maxFiles) {

            return `Select a maximum of ${maxFiles} photograph(s).`;
        }

        for (const file of files) {

            if (!allowedTypes.includes(file.type)) {

                return `${file.name}: unsupported image format.`;
            }

            if (
                file.size <= 0 ||
                file.size > maxFileSize
            ) {

                return `${file.name}: invalid size or larger than 10 MB.`;
            }
        }

        return "";
    }


    // ====================================
    // UPDATE ACTUAL FILE INPUT
    // ====================================

    function syncFileInput() {

        if (!canManageFiles) return;

        const transfer = new DataTransfer();

        selectedFiles.forEach(function (file) {

            transfer.items.add(file);
        });

        fileInput.files = transfer.files;
    }


    // ====================================
    // RELEASE PREVIEW MEMORY
    // ====================================

    function clearPreviewURLs() {

        previewURLs.forEach(function (url) {

            URL.revokeObjectURL(url);
        });

        previewURLs = [];
    }


    // ====================================
    // RENDER IMAGE PREVIEWS
    // ====================================

    function renderPreviews() {

        if (!previewContainer) return;

        clearPreviewURLs();

        previewContainer.replaceChildren();

        selectedFiles.forEach(function (file, index) {

            const item = document.createElement("div");

            item.className = "ga-preview-item";

            const image = document.createElement("img");

            const previewURL = URL.createObjectURL(file);

            previewURLs.push(previewURL);

            image.src = previewURL;

            image.alt = file.name;

            const name = document.createElement("span");

            name.textContent = file.name;

            name.title = file.name;

            item.append(image, name);


            // REMOVE SELECTED IMAGE

            if (canManageFiles) {

                const removeButton =
                    document.createElement("button");

                removeButton.type = "button";

                removeButton.className =
                    "ga-preview-remove";

                removeButton.textContent = "×";

                removeButton.setAttribute(
                    "aria-label",
                    "Remove " + file.name
                );

                removeButton.addEventListener(
                    "click",
                    function () {

                        selectedFiles.splice(index, 1);

                        syncFileInput();

                        renderPreviews();
                    }
                );

                item.appendChild(removeButton);
            }

            previewContainer.appendChild(item);
        });


        // UPDATE SELECTED FILE COUNT

        if (selectedFiles.length === 0) {

            showMessage("No photographs selected.");

        } else {

            const totalBytes = selectedFiles.reduce(
                (total, file) => total + file.size,
                0
            );

            const totalMB = (
                totalBytes / 1024 / 1024
            ).toFixed(2);

            showMessage(
                `${selectedFiles.length} photograph(s) selected — ${totalMB} MB`
            );
        }
    }


    // ====================================
    // HANDLE FILE SELECTION
    // ====================================

    function handleFiles(files, append = false) {

        let incomingFiles = Array.from(files);

        if (append && fileInput.multiple) {

            incomingFiles = [
                ...selectedFiles,
                ...incomingFiles
            ];
        }

        const validationError =
            validateFiles(incomingFiles);

        if (validationError) {

            selectedFiles = [];

            fileInput.value = "";

            renderPreviews();

            showMessage(validationError, true);

            return;
        }

        selectedFiles = incomingFiles;

        syncFileInput();

        renderPreviews();
    }


    if (fileInput) {

        fileInput.addEventListener("change", function () {

            handleFiles(fileInput.files);
        });
    }


    // ====================================
    // DRAG AND DROP
    // ====================================

    if (uploadZone && fileInput && canManageFiles) {

        ["dragenter", "dragover"].forEach(function (eventName) {

            uploadZone.addEventListener(
                eventName,
                function (event) {

                    event.preventDefault();

                    uploadZone.classList.add(
                        "ga-drag-active"
                    );
                }
            );
        });

        ["dragleave", "drop"].forEach(function (eventName) {

            uploadZone.addEventListener(
                eventName,
                function (event) {

                    event.preventDefault();

                    uploadZone.classList.remove(
                        "ga-drag-active"
                    );
                }
            );
        });

        uploadZone.addEventListener("drop", function (event) {

            if (event.dataTransfer.files.length > 0) {

                handleFiles(
                    event.dataTransfer.files,
                    fileInput.multiple
                );
            }
        });
    }


    // ====================================
    // VALIDATE BEFORE SUBMISSION
    // ====================================

    if (uploadForm && fileInput) {

        uploadForm.addEventListener(
            "submit",
            function (event) {

                const files = Array.from(fileInput.files);

                const validationError =
                    validateFiles(files);

                if (validationError) {

                    event.preventDefault();

                    showMessage(validationError, true);

                    return;
                }

                if (
                    fileInput.required &&
                    files.length === 0
                ) {

                    event.preventDefault();

                    showMessage(
                        "Please select photographs.",
                        true
                    );

                    return;
                }

                if (submitButton) {

                    submitButton.disabled = true;

                    submitButton.innerHTML =

                        '<i class="fa-solid fa-spinner fa-spin"></i> Processing...';
                }
            }
        );
    }


    // ====================================
    // GALLERY SEARCH AND FILTER
    // ====================================

    const cards = Array.from(
        document.querySelectorAll(".ga-photo-card")
    );

    const searchInput = document.getElementById(
        "gallery-search"
    );

    const categoryFilter = document.getElementById(
        "gallery-category-filter"
    );

    const statusFilter = document.getElementById(
        "gallery-status-filter"
    );

    const resultCount = document.getElementById(
        "gallery-result-count"
    );

    const emptyState = document.getElementById(
        "gallery-empty-state"
    );


    function filterPhotos() {

        const keyword = (
            searchInput?.value || ""
        ).trim().toLowerCase();

        const category =
            categoryFilter?.value || "all";

        const status =
            statusFilter?.value || "all";

        let visibleCount = 0;

        cards.forEach(function (card) {

            const matchesSearch = (
                card.dataset.search || ""
            ).toLowerCase().includes(keyword);

            const matchesCategory =
                category === "all" ||
                card.dataset.category === category;

            let matchesStatus = true;

            if (status === "featured") {

                matchesStatus =
                    card.dataset.featured === "1";

            } else if (status !== "all") {

                matchesStatus =
                    card.dataset.status === status;
            }

            const visible =
                matchesSearch &&
                matchesCategory &&
                matchesStatus;

            card.hidden = !visible;

            if (visible) {

                visibleCount++;
            }
        });

        if (resultCount) {

            resultCount.textContent =
                visibleCount +
                (visibleCount === 1 ? " Photo" : " Photos");
        }

        if (emptyState) {

            emptyState.hidden = visibleCount !== 0;
        }
    }


    searchInput?.addEventListener(
        "input",
        filterPhotos
    );

    categoryFilter?.addEventListener(
        "change",
        filterPhotos
    );

    statusFilter?.addEventListener(
        "change",
        filterPhotos
    );


    // ====================================
    // DELETE CONFIRMATION
    // ====================================

    document.querySelectorAll(".ga-delete-form")
        .forEach(function (form) {

            form.addEventListener(
                "submit",
                function (event) {

                    const confirmed = window.confirm(

                        "Are you sure you want to delete this photograph?\n\n" +

                        "The database record and uploaded image will be permanently removed."

                    );

                    if (!confirmed) {

                        event.preventDefault();
                    }
                }
            );
        });


    // ====================================
    // CLEANUP
    // ====================================

    window.addEventListener("pagehide", function (event) {

        if (!event.persisted) {

            clearPreviewURLs();
        }
    });

    window.addEventListener("pageshow", function () {

        if (submitButton) {

            submitButton.disabled = false;

            const editing = uploadForm?.querySelector(
                'input[name="action"]'
            )?.value === "edit";

            submitButton.textContent = editing
                ? "Save Changes"
                : "Upload Photographs";
        }
    });


    console.log(
        "ChordLine Gallery Management initialized successfully."
    );

});