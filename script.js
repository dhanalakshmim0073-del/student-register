/*
 * JavaScript + jQuery Client-Side Validation & Interactive Effects
 * Note: PHP (process.php) always performs the final server-side validation.
 */

// ---------------------------------------------------------
// Part 1: Basic JavaScript Validation Helper Functions
// ---------------------------------------------------------
function isValidName(name) {
    return /^[a-zA-Z\s.'-]{2,100}$/.test(name);
}

function isValidNationality(value) {
    return /^[a-zA-Z\s-]{2,60}$/.test(value);
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function isValidMobile(rawMobile) {
    var digits = rawMobile.replace(/[\s\-]+/g, "");
    return /^[0-9]{10}$/.test(digits);
}

function isFutureDate(dateString) {
    var today = new Date().toISOString().split("T")[0];
    return dateString > today;
}

function isValidPassingYear(yearString) {
    var maxYear = new Date().getFullYear() + 1;
    var num = Number(yearString);
    return /^\d{4}$/.test(yearString) && num >= 1950 && num <= maxYear;
}

function isValidScore(scoreRaw) {
    var cleaned = scoreRaw.replace(/%+$/, "").trim();
    return cleaned !== "" && !isNaN(cleaned) && Number(cleaned) >= 0 && Number(cleaned) <= 100;
}

// ---------------------------------------------------------
// Part 2: jQuery Validation, Highlighting & Fade-In Effect
// ---------------------------------------------------------
if (typeof window.jQuery !== "undefined") {
    $(document).ready(function () {
        // Simple fade-in effect when the result page (result.php) loads.
        var $resultCard = $(".result-card");
        if ($resultCard.length) {
            $resultCard.hide().fadeIn(700);
        }

        var $form = $("#applicationForm");
        var $errorBanner = $("#clientErrorBanner");

        if (!$form.length) {
            return;
        }

        // Helper: clear all client-side error messages and highlights.
        function clearAllErrors() {
            $form.find(".js-error").text("");
            $form.find(".input-error").removeClass("input-error");
            $form.find(".options-error").removeClass("options-error");
            $errorBanner.addClass("hidden").empty();
        }

        // Helper: clear error highlight for a single field.
        function clearFieldError(fieldName) {
            $form.find('.js-error[data-for="' + fieldName + '"]').text("");
            $form.find('[name="' + fieldName + '"]').removeClass("input-error");
            $form.find('.inline-options[data-group="' + fieldName + '"]').removeClass("options-error");
        }

        // Helper: show an error message and highlight the field.
        function setFieldError(fieldName, message) {
            $form.find('.js-error[data-for="' + fieldName + '"]').text(message);

            var $group = $form.find('.inline-options[data-group="' + fieldName + '"]');
            if ($group.length) {
                $group.addClass("options-error");
            } else {
                $form.find('[name="' + fieldName + '"]').addClass("input-error");
            }
        }

        // Validate a single field by name. Returns error string or "" if valid.
        function validateField(fieldName) {
            var val = "";

            if (fieldName === "full_name") {
                val = $("#full_name").val().trim();
                if (val === "") return "Full Name is required.";
                if (!isValidName(val)) return "Enter a valid Full Name (letters and spaces only).";
            } else if (fieldName === "dob") {
                val = $("#dob").val().trim();
                if (val === "") return "Date of Birth is required.";
                if (isFutureDate(val)) return "Date of Birth cannot be in the future.";
            } else if (fieldName === "gender") {
                if (!$form.find('input[name="gender"]:checked').length) {
                    return "Please select your Gender.";
                }
            } else if (fieldName === "nationality") {
                val = $("#nationality").val().trim();
                if (val === "") return "Nationality is required.";
                if (!isValidNationality(val)) return "Enter a valid Nationality (letters and spaces only).";
            } else if (fieldName === "email") {
                val = $("#email").val().trim();
                if (val === "") return "Email Address is required.";
                if (!isValidEmail(val)) return "Please enter a valid Email Address.";
            } else if (fieldName === "mobile") {
                val = $("#mobile").val().trim();
                if (val === "") return "Mobile Number is required.";
                if (!isValidMobile(val)) return "Please enter a valid 10-digit Mobile Number.";
            } else if (fieldName === "address") {
                val = $("#address").val().trim();
                if (val === "") return "Residential Address is required.";
                if (val.length < 5) return "Residential Address must be at least 5 characters.";
            } else if (fieldName === "qualification") {
                if ($("#qualification").val() === "") return "Please select your Highest Qualification.";
            } else if (fieldName === "college_name") {
                if ($("#college_name").val().trim() === "") return "College / School Name is required.";
            } else if (fieldName === "university_board") {
                if ($("#university_board").val().trim() === "") return "University / Board is required.";
            } else if (fieldName === "year_of_passing") {
                val = $("#year_of_passing").val().trim();
                if (val === "") return "Year of Passing is required.";
                if (!isValidPassingYear(val)) {
                    return "Enter a valid Year of Passing (1950 to " + (new Date().getFullYear() + 1) + ").";
                }
            } else if (fieldName === "percentage_cgpa") {
                val = $("#percentage_cgpa").val().trim();
                if (val === "") return "Percentage / CGPA is required.";
                if (!isValidScore(val)) return "Percentage / CGPA must be a number between 0 and 100.";
            } else if (fieldName === "course") {
                if ($("#course").val() === "") return "Please select a Course Applied For.";
            } else if (fieldName === "application_date") {
                if ($("#application_date").val().trim() === "") return "Application Date is required.";
            } else if (fieldName === "study_mode") {
                if (!$form.find('input[name="study_mode"]:checked').length) {
                    return "Please select a Study Mode (Regular or Distance).";
                }
            } else if (fieldName === "languages") {
                var checkedCount = $form.find('input[name="languages[]"]:checked').length;
                var otherLang = $("#other_language").val().trim();
                if (checkedCount === 0 && otherLang === "") {
                    return "Please select at least one Language Known (or enter Other Language).";
                }
            }

            return "";
        }

        // All required fields to check on submit.
        var requiredFields = [
            "full_name",
            "dob",
            "gender",
            "nationality",
            "email",
            "mobile",
            "address",
            "qualification",
            "college_name",
            "university_board",
            "year_of_passing",
            "percentage_cgpa",
            "course",
            "application_date",
            "study_mode",
            "languages"
        ];

        // Live jQuery validation when leaving a field or changing a selection.
        $form.on("blur change", "input, select, textarea", function () {
            var name = $(this).attr("name") || "";
            if (name === "languages[]" || name === "other_language") {
                name = "languages";
            }

            if (requiredFields.indexOf(name) === -1) {
                return;
            }

            var message = validateField(name);
            if (message !== "") {
                setFieldError(name, message);
            } else {
                clearFieldError(name);
            }
        });

        // Validate all fields on submit before sending POST request to process.php.
        $form.on("submit", function (event) {
            clearAllErrors();
            var errorList = [];

            $.each(requiredFields, function (_, fieldName) {
                var message = validateField(fieldName);
                if (message !== "") {
                    setFieldError(fieldName, message);
                    errorList.push(message);
                }
            });

            if (errorList.length > 0) {
                event.preventDefault();

                var $title = $("<strong>").text("Please fix the following errors:");
                var $ul = $("<ul>");
                $.each(errorList, function (_, msg) {
                    $ul.append($("<li>").text(msg));
                });

                $errorBanner.empty().append($title, $ul).removeClass("hidden").hide().fadeIn(250);
                $("html, body").animate({
                    scrollTop: $errorBanner.offset().top - 80
                }, 300);
            }
        });

        // Clear all highlights and messages when Reset Form is clicked.
        $form.on("reset", function () {
            setTimeout(clearAllErrors, 0);
        });
    });
}
