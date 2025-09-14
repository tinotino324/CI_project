<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- jQuery first -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .has-error input{
        border: 1px solid var(--bs-red) !important;
    }
    </style>
</head>

<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
        <h3 class="text-center mb-4">Register</h3>
        <div class="alert alert-success d-none" id="errorMsg"></div>

        <div class='form-group col-lg-12 mb-3' id='nameDiv'>
            <label for="name" class="form-label">Full Name</label><span class="text-danger">*</span>
            <input type="name" name="name" id="name" class="form-control" value="" required autofocus>
            <span class="control-label text-danger" id="name_err">
        </div>

        <!-- <div class='form-group col-lg-12 mb-3' id='fileDiv'>
            <label for="profile" class="form-label">Upload Profile</label><span class="text-danger">*</span>
            <input type="file" name="profile" id="profile" class="form-control" accept="image/*" required>
            <span class="control-label text-danger" id="file_err"></span>
        </div> -->

        <div class='form-group col-lg-12 mb-3' id='emailDiv'>
            <label for="email" class="form-label">Email address</label><span class="text-danger">*</span>
            <input type="email" name="email" id="email" class="form-control" value="" required autofocus>
            <span class="control-label text-danger" id="email_err">
        </div>

        <div class='form-group col-lg-12 mb-3' id='passwordDiv'>
            <label for="password" class="form-label">Password</label><span class="text-danger">*</span>
            <input type="password" name="password" id="password" class="form-control" required>
            <span class="control-label text-danger" id="password_err">
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary" onclick="Register()">Save</button>
        </div>
    </div>

    <div class="modal fade" id="otpModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Enter OTP</h5>
                <div class="alert alert-success d-none" id="otperrorMsg"></div>
            </div>
            <div class="modal-body">
                <div class='form-group col-lg-12 mb-3' id='otpInputDiv'>
                    <label for="otpInput" class="form-label">OTP</label><span class="text-danger">*</span>
                    <input type="name" name="name" id="otpInput" placeholder="Enter OTP" class="form-control" required>
                    <span class="control-label text-danger" id="otpInput_err">
                </div>
                <input type="hidden" id="userId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="verifyOtpBtn" onclick="otoVerify()">Verify OTP</button>
            </div>
            </div>
        </div>
    </div>
    
</body>
</html>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

    function Register()
    {
        var formData = new FormData();
        formData.append('username', $("#name").val());
        formData.append('email', $("#email").val());
        formData.append('password', $("#password").val());

        var errorCount  = 0

        if(errorCount == 0)
        {
            $.ajax({
                type: 'POST',
                url: '<?= base_url('auth/register') ?>',
                data: formData,
                dataType: 'html',
                contentType: false,
                processData: false,  
                success: function(data) 
                {
                    var result = JSON.parse(data);

                    if(result.status == true)
                    {
                        $("#errorMsg").removeClass('d-none');
                        $("#errorMsg").html(result.message);
                        $("#nameDiv").removeClass("has-error");
                        $("#name_err").text("");
                        $("#emailDiv").removeClass("has-error");
                        $("#email_err").text("");
                        $("#passwordDiv").removeClass("has-error");
                        $("#password_err").text("");
                        
                        setTimeout(() => {
                            $('#userId').val(result.user_id); // store user id in modal
                            $('#otpModal').modal('show');  // open OTP modal
                        }, 1000);
                    }
                    else
                    {
                        if(result.message)
                        {
                            if(result.message.username)
                            {
                                $("#nameDiv").addClass("has-error");
                                $("#name_err").text(result.message.username);
                            }
                            else
                            {
                                $("#nameDiv").removeClass("has-error");
                                $("#name_err").text("");
                            }
                            if(result.message.email)
                            {
                                $("#emailDiv").addClass("has-error");
                                $("#email_err").text(result.message.email);
                            }
                            else
                            {
                                $("#emailDiv").removeClass("has-error");
                                $("#email_err").text("");
                            }
                            if(result.message.password)
                            {
                                $("#passwordDiv").addClass("has-error");
                                $("#password_err").text(result.message.password);
                            }
                            else
                            {
                                $("#passwordDiv").removeClass("has-error");
                                $("#password_err").text("");
                            }
                            if(result.message.profile)
                            {
                                $("#fileDiv").addClass("has-error");
                                $("#file_err").text(result.message.profile);
                            }
                            else
                            {
                                $("#fileDiv").removeClass("has-error");
                                $("#file_err").text("");
                            }
                        }
                        else
                        {
                            $("#errorMsg").removeClass('d-none');
                            $("#errorMsg").html(result.errors);
                            $('#email_err').text("");
                            $('#password_err').text("");
                            $("#emailDiv").removeClass("has-error");
                            $("#passwordDiv").removeClass("has-error");
                        }
                    }
                }
            });
        }
        
    }

   function otoVerify()
   {
        var otp = $('#otpInput').val();
        var user_id = $('#userId').val();

        $.ajax({
            url: '<?= base_url("auth/verify_otp") ?>',
            type: 'POST',
            data: {otp: otp, user_id: user_id},
            dataType: 'json',
            success: function(result)
            {
                if(result.status == true)
                {
                    $("#otperrorMsg").removeClass('d-none');
                    $("#otperrorMsg").html(result.message);
                    $("#otpInputDiv").removeClass("has-error");
                    $("#otpInput_err").text("");
                        
                    setTimeout(() => {
                        $('#otpModal').modal('hide');
                        window.location.href = result.redirect_url;
                    }, 1000);
                    
                } 
                else 
                {
                    if(result.message.otp)
                    {
                        $("#otpInputDiv").addClass("has-error");
                        $("#otpInput_err").text(result.message.otp);
                    }
                    else
                    {
                        $("#otpInputDiv").removeClass("has-error");
                        $("#otpInput_err").text("");
                    }
                    
                }
            }
        });
    };
</script>    
