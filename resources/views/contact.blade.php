<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Contact Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #ebeaeaff;
            font-family: 'Inter', sans-serif;
        }

        .contact-header {
            background-color: #023162;
            color: white;
            padding: 40px 20px;
            text-align: center;
            position: relative;
            z-index: 1;
            /* lower so form card can overlap */
        }

        .contact-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .header-logo {
            position: absolute;
            z-index: 10;
            top: 10px;
            left: 20px;
            max-width: 200px;
            height: auto;
        }

        .contact-form-card {
            position: relative;
            z-index: 10;
            /* ensures it's on top of the header */
            margin-top: -40px;
            /* optional small lift */
            background: #F6F6F6;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        @media (max-width: 576px) {
            .contact-form-card {
                padding: 20px;
            }

            .contact-header {
                padding: 20px 10px;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="contact-header">
        <img src="{{ asset('images/pbb_logo3.png') }}" alt="Logo" class="header-logo">
        <h1>Contact Us</h1>
        <p>If your concerns were not addressed by any of our resources, send an email via the form below</p>
    </div>

    <!-- Contact Form -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="contact-form-card">
                    <form>
                        <div class="row align-items-center">
                            <!-- Radio buttons -->
                            <div class="col-md-7 mb-3">
                                <label class="form-label d-block">Are you a PBB Client?</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="bpi_client" id="bpi_yes" value="Yes" checked>
                                    <label class="form-check-label" for="bpi_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="bpi_client" id="bpi_no" value="No">
                                    <label class="form-check-label" for="bpi_no">No</label>
                                </div>
                            </div>
                        </div>

                        <p class="mt-4">Personal Information</p>

                        <!-- Wrapper for YES (PBB Client) -->
                        <div id="pbbClientFields" class="row mb-4">
                            <div class="col-12 col-md-4 mb-3">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" placeholder=" ">
                                    <label for="email">Email address</label>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="form-floating">
                                    <select class="form-select" id="card_type" aria-label="Card Type">
                                        <option value="1" selected>Account Number</option>
                                        <option value="2">Credit Card</option>
                                    </select>
                                    <label for="card_type">Card Type</label>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="cardNumber" placeholder=" " />
                                    <label id="cardNumberLabel" for="cardNumber">Select Card Type First</label>
                                </div>
                            </div>
                        </div>

                        <!-- Wrapper for NO (Not a PBB Client) -->
                        <div id="nonClientFields" class="row mb-4" style="display:none;">
                            <div class="col-md-2 mb-3">
                                <div class="form-floating">
                                    <select class="form-select" id="title" aria-label="Title">
                                        <option value="" selected disabled>Select</option>
                                        <option value="Mr">Mr</option>
                                        <option value="Ms">Ms</option>
                                        <option value="Mrs">Mrs</option>
                                    </select>
                                    <label for="title">Title</label>
                                </div>
                            </div>

                            <div class="col-md-5 mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="firstName" placeholder=" ">
                                    <label for="firstName">First Name</label>
                                </div>
                            </div>

                            <div class="col-md-5 mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="lastName" placeholder=" ">
                                    <label for="lastName">Last Name</label>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input type="tel" class="form-control" id="mobile" placeholder=" ">
                                    <label for="mobile">Mobile Number</label>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="nonClientEmail" placeholder=" ">
                                    <label for="nonClientEmail">Email Address</label>
                                </div>
                            </div>
                        </div>


                        <p class="mt-4">Details of Concern</p>
                        <div class="row">
                            <div class="row">
                                <!-- Category -->
                                <div class="col-12 col-md-6 mb-3">
                                    <div class="form-floating">
                                        <select class="form-select" id="category" aria-label="Category">
                                            <option value="" selected disabled>Select Category</option>
                                            <option value="ATM">ATM Complaint</option>
                                            <option value="Deposit">Deposit</option>
                                        </select>
                                        <label for="category">Category</label>
                                    </div>
                                </div>
                                <!-- Sub-category -->
                                <div class="col-12 col-md-6 mb-3" id="subcategoryWrapper" style="display:none;">
                                    <div class="form-floating">
                                        <select class="form-select" id="subcategory" aria-label="Sub Category">
                                            <option value="" selected>Select Sub Category</option>
                                        </select>
                                        <label for="subcategory">Sub Category</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 col-md-12 mb-3">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="message" placeholder=" " style="height: 120px"></textarea>
                                        <label for="email">Summary of Concern/Inquiries</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-5">
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-lg" style="background-color:#00A8CF; color:white; border:none;">Submit</button>
                                    </div>
                                </div>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>


<script>
    const select = document.getElementById("card_type");
    const cardNumberInput = document.getElementById("cardNumber");
    const cardNumberLabel = document.getElementById("cardNumberLabel");

    function updateCardField(value) {
        if (value === "1") {
            cardNumberLabel.textContent = "Last 4 digits of Account number";
            cardNumberInput.placeholder = "1234";
            cardNumberInput.value = ""; // reset input
            cardNumberInput.maxLength = 4;
        } else if (value === "2") {
            cardNumberLabel.textContent = "10 digits of your Credit card number";
            cardNumberInput.placeholder = "1234567890";
            cardNumberInput.value = "";
            cardNumberInput.maxLength = 10;
        }
    }

    // Run when select changes
    select.addEventListener("change", function() {
        updateCardField(this.value);
    });

    // Run once on page load (for default selection)
    updateCardField(select.value);

    // Restrict to numbers only
    cardNumberInput.addEventListener("input", function() {
        this.value = this.value.replace(/\D/g, "");
    });
</script>

<script>
    const categorySelect = document.getElementById("category");
    const subCategorySelect = document.getElementById("subcategory");
    const subCategoryWrapper = document.getElementById("subcategoryWrapper");

    const subCategories = {
        ATM: ["ATM Card Inquiry", "ATM Vandalism", "Bills Payment"],
        Deposit: ["Remittance", "Statement of Account", "Deposit Inquiries and Transactions"]
    };

    categorySelect.addEventListener("change", function() {
        const selectedCategory = this.value;

        // Reset sub-category
        subCategorySelect.innerHTML = '<option value="" selected disabled>Select Sub Category</option>';

        if (selectedCategory && subCategories[selectedCategory]) {
            subCategories[selectedCategory].forEach(item => {
                let option = document.createElement("option");
                option.value = item.toLowerCase();
                option.textContent = item;
                subCategorySelect.appendChild(option);
            });

            // Show the subcategory dropdown
            subCategoryWrapper.style.display = "block";
        } else {
            // Hide if no category selected
            subCategoryWrapper.style.display = "none";
        }
    });
</script>
<script>
    const yesRadio = document.getElementById("bpi_yes");
    const noRadio = document.getElementById("bpi_no");
    const pbbClientFields = document.getElementById("pbbClientFields");
    const nonClientFields = document.getElementById("nonClientFields");

    // Toggle fields based on selection
    function togglePersonalInfo() {
        if (yesRadio.checked) {
            pbbClientFields.style.display = "flex";
            nonClientFields.style.display = "none";
        } else if (noRadio.checked) {
            pbbClientFields.style.display = "none";
            nonClientFields.style.display = "flex";
        }
    }

    // Add event listeners
    yesRadio.addEventListener("change", togglePersonalInfo);
    noRadio.addEventListener("change", togglePersonalInfo);

    // Run once on load
    togglePersonalInfo();
</script>

</html>