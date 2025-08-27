
    $(document).ready(function() {
        // Initialize flatpickr for dob input
        $("#dob").flatpickr({
            dateFormat: "d/m/Y",
            maxDate: new Date(2007, 7, 14), // August 14, 2007 (18 years before today)
            onOpen: function() {
                $("#dob").focus();
            },
            onChange: function(selectedDates, dateStr, instance) {
                calculateAge(dateStr);
            }
        });

        // Calculate age on focusout
        $("#dob").on("focusout", function() {
            let dateStr = $(this).val();
            if (dateStr) {
                calculateAge(dateStr);
            } else {
                $("#age").val("");
                $("#submitBtn").prop("disabled", true);
            }
        });

        function calculateAge(dateStr) {
            // Parse the date string in dd/mm/yyyy format
            let parts = dateStr.split("/");
            let dob = new Date(parts[2], parts[1] - 1, parts[0]); // year, month (0-based), day
            let today = new Date(2025, 7, 14); // August 14, 2025

            // Calculate age
            let age = today.getFullYear() - dob.getFullYear();
            let monthDiff = today.getMonth() - dob.getMonth();
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
                age--;
            }

            // Update age field
            $("#age").val(age >= 0 ? age : "");

            // Enable submit button (redundant since flatpickr restricts to age >= 18)
            $("#submitBtn").prop("disabled", age < 18 || isNaN(age));
        }
    });
