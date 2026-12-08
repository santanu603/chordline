document.addEventListener("DOMContentLoaded", function () {

    // ====================================
    // PREVENT DUPLICATE INITIALIZATION
    // ====================================

    if (window.chordlineConcertAdminInitialized) {

        return;
    }

    window.chordlineConcertAdminInitialized = true;


    // ====================================
    // ENTRY TYPE AND TICKET PRICE
    // ====================================

    const entryType = document.getElementById(
        "entry_type"
    );

    const ticketPriceField = document.getElementById(
        "ticket-price-field"
    );

    const ticketPrice = document.getElementById(
        "ticket_price"
    );


    function updateTicketPrice() {

        if (
            !entryType ||
            !ticketPriceField ||
            !ticketPrice
        ) {

            return;
        }

        const isPaid =
            entryType.value === "paid";

        ticketPriceField.hidden = !isPaid;

        ticketPrice.required = isPaid;

        ticketPrice.disabled = !isPaid;
    }


    entryType?.addEventListener(
        "change",
        updateTicketPrice
    );

    updateTicketPrice();


    // ====================================
    // POSTER IMAGE PREVIEW
    // ====================================

    const posterInput = document.getElementById(
        "poster"
    );

    const previewContainer = document.getElementById(
        "concert-poster-preview"
    );

    const previewImage = document.getElementById(
        "concert-preview-image"
    );

    const fileName = document.getElementById(
        "poster-file-name"
    );

    const removePoster = document.getElementById(
        "remove_poster"
    );

    const originalPoster =
        previewImage?.getAttribute("src") || "";

    let previewUrl = null;


    function restoreOriginalPoster() {

        if (previewUrl) {

            URL.revokeObjectURL(previewUrl);

            previewUrl = null;
        }

        if (originalPoster && !removePoster?.checked) {

            previewImage.src = originalPoster;

            previewContainer.hidden = false;

        } else {

            previewImage.removeAttribute("src");

            previewContainer.hidden = true;
        }

        fileName.textContent = "";
    }


    posterInput?.addEventListener(
        "change",
        function () {

            const file = this.files[0];

            if (!file) {

                restoreOriginalPoster();

                return;
            }


            // ALLOWED FILE TYPES

            const allowedTypes = [

                "image/jpeg",

                "image/png",

                "image/webp"

            ];


            if (!allowedTypes.includes(file.type)) {

                alert(
                    "Only JPG, PNG and WEBP images are allowed."
                );

                this.value = "";

                restoreOriginalPoster();

                return;
            }


            // MAXIMUM FILE SIZE

            const maxSize = 5 * 1024 * 1024;

            if (file.size > maxSize) {

                alert(
                    "Poster file size must not exceed 5 MB."
                );

                this.value = "";

                restoreOriginalPoster();

                return;
            }


            // REMOVE PREVIOUS PREVIEW URL

            if (previewUrl) {

                URL.revokeObjectURL(previewUrl);
            }


            // CREATE IMAGE PREVIEW

            previewUrl = URL.createObjectURL(file);

            previewImage.src = previewUrl;

            previewContainer.hidden = false;

            fileName.textContent =

                file.name +

                " (" +

                (file.size / 1024 / 1024).toFixed(2) +

                " MB)";


            if (removePoster) {

                removePoster.checked = false;
            }
        }
    );


    // ====================================
    // REMOVE EXISTING POSTER
    // ====================================

    removePoster?.addEventListener(
        "change",
        function () {

            if (this.checked && posterInput) {

                posterInput.value = "";
            }

            restoreOriginalPoster();
        }
    );


    // ====================================
    // DELETE CONFIRMATION
    // ====================================

    const deleteForms = document.querySelectorAll(
        ".concert-delete-form"
    );

    deleteForms.forEach(function (form) {

        form.addEventListener(
            "submit",
            function (event) {

                const eventName =

                    form.dataset.eventName ||

                    "this concert";

                const confirmed = window.confirm(

                    'Are you sure you want to delete "' +

                    eventName +

                    '"?\n\n' +

                    "The concert and its uploaded poster " +

                    "will be permanently deleted."

                );

                if (!confirmed) {

                    event.preventDefault();
                }
            }
        );
    });


    // ====================================
    // PREVENT ACCIDENTAL DOUBLE SUBMISSION
    // ====================================

    const concertForm = document.getElementById(
        "concert-management-form"
    );

    concertForm?.addEventListener(
        "submit",
        function () {

            const submitButton =

                concertForm.querySelector(
                    'button[type="submit"]'
                );

            if (submitButton) {

                submitButton.disabled = true;

                submitButton.innerHTML =

                    '<i class="fa-solid fa-spinner fa-spin"></i> ' +

                    "Saving Concert...";
            }
        }
    );


    // RESTORE BUTTON WHEN RETURNING FROM BROWSER CACHE

    window.addEventListener("pageshow", function (event) {

        if (event.persisted && concertForm) {

            const button = concertForm.querySelector(
                'button[type="submit"]'
            );

            const editing = Number(
                concertForm.querySelector('[name="id"]').value
            ) > 0;

            button.disabled = false;

            button.textContent = editing
                ? "Update Concert"
                : "Save Concert";
        }
    });


    console.log(
        "ChordLine Concert Management initialized."
    );

});