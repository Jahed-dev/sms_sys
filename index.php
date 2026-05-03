<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Admission System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 50px;
        }
        .form-container {
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-width: 700px;
            margin: auto;
        }
        .hidden-field {
            display: none;
        }
       .text-center{
         padding: 20px;
         background-color: rgba(0, 123, 194, 0.92);
         color: white;
       }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <h2 class="text-center mb-4">Student Admission Form</h2>
        <form action="./controller/admission.php" method="post" id="admissionForm">
            
            <div class="mb-3">
                <label for="studentName" class="form-label">Full Name *</label>
                <input type="text" class="form-control" name="studentName" placeholder="Enter full name" >
                <span class= "text-danger">
                  <?= $_SESSION['form_errors']['name_err'] ?? '' ?>
                </span> 
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email</label>
                  <input type="text" class="form-control" name="email" placeholder="email@example.com">
                    <span class= "text-danger">
                         <?= $_SESSION['form_errors']['email_err'] ?? '' ?>
                    </span> 
                </div>
                <div class="col-md-6 mb-3">
                    <label for="phone" class="form-label">Phone *</label>
                    <input type="tel" class="form-control" name="phone" placeholder="017XXXXXXXX" >
                     <span class= "text-danger">
                         <?= $_SESSION['form_errors']['phone_err'] ?? '' ?>
                    </span> 
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="age" class="form-label">Age *</label>
                    <input type="number" class="form-control" name="age" min="5" max="100" >
                        <span class= "text-danger">
                            <?= $_SESSION['form_errors']['age_err'] ?? '' ?>
                        </span>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="dob" class="form-label">Date of Birth *</label>
                    <input type="date" class="form-control" name="dob">
                   
                </div>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address *</label>
                <input type="text" class="form-control" name="address" placeholder="Full address">
                 <span class= "text-danger">
                    <?= $_SESSION['form_errors']['address_err'] ?? '' ?>
                </div>

            <div class="mb-3">
                <label for="paymentGateway" class="form-label">Payment Method *</label>
                <select class="form-select" id="paymentGateway" required onchange="toggleTransactionField()">
                    <option value="" selected disabled>Choose...</option>
                    <option value="Cash">Cash</option>
                    <option value="Bkash">bKash</option>
                </select>
            </div>

            <div class="mb-3 hidden-field" id="trxField">
                <label for="transactionId" class="form-label">bKash Transaction ID *</label>
                <input type="text" class="form-control" name="transactionId" placeholder="Enter TrxID">
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Submit Admission</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleTransactionField() {
        const paymentMethod = document.getElementById('paymentGateway').value;
        const trxField = document.getElementById('trxField');
        const trxInput = document.getElementById('transactionId');

        if (paymentMethod === 'Bkash') {
            trxField.classList.remove('hidden-field');
            trxInput.setAttribute('required', 'required');
        } else {
            trxField.classList.add('hidden-field');
            trxInput.removeAttribute('required');
            trxInput.value = ''; // Clear input if user switches back to Cash
        }
    }

    // Basic form submission handler
    document.getElementById('admissionForm').addEventListener('submit', function(event) {
        // event.preventDefault();
        // alert('Form submitted successfully!');
    });
</script>

</body>
</html>