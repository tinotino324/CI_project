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
        <h3 class="text-center mb-4">Login</h3>
        <div class="alert alert-danger d-none" id="errorMsg"></div>
        <div class='form-group col-lg-12 mb-3' id='emailDiv'>
            <label for="email" class="form-label">Email address</label>
            <input type="email" name="email" id="email" class="form-control" value="" required autofocus>
            <span class="control-label text-danger" id="email_err">
        </div>

        <div class='form-group col-lg-12 mb-3' id='passwordDiv'>
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
            <span class="control-label text-danger" id="password_err">
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary" onclick="login()">Login</button>
        </div>
        <small class="text-center">
            <a href="<?= base_url('register') ?>" class="btn btn-link">Register</a>
        </small>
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

    function login()
    {
        var email       = $("#email").val();
        var password    = $("#password").val();
        var errorCount  = 0

        // if(name == '')
        // {
        //     $("#author_nameDiv").addClass('has-error');
        //     $("#auther_name_error").text("This filed is required !");
        //     errorCount++;
        // }
        // else
        // {
        //     $("#author_nameDiv").removeClass('has-error');
        //     $("#auther_name_error").text("");
        // }

        if(errorCount == 0)
        {
            $.ajax({
                type: 'POST',
                url: '<?= base_url('auth/login_check') ?>',
                data: {
                    'password': password,
                    'email'   : email,   
                },
                dataType: 'html',
                success: function(data) 
                {
                    var result = JSON.parse(data);

                    if(result.status == true)
                    {
                        $("#errorMsg").removeClass('d-none');
                        $("#errorMsg").removeClass('alert-danger');
                        $("#errorMsg").addClass('alert-success');
                        $("#errorMsg").html(result.message);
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
                        if(result.message.email || result.message.password)
                        {
                            var mailErrMsg      = result.message.email ? result.message.email : '';
                            var passwordErrMsg  = result.message.password ? result.message.password : '';

                            $('#email_err').text(mailErrMsg);
                            $('#password_err').text(passwordErrMsg);
                            (mailErrMsg != '' )? $("#emailDiv").addClass("has-error") : $("#emailDiv").removeClass("has-error");
                            (passwordErrMsg != '') ? $("#passwordDiv").addClass("has-error") : $("#passwordDiv").removeClass("has-error");
                        }
                        else
                        {
                            $("#errorMsg").removeClass('d-none');
                            $("#errorMsg").html(result.message);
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
            url: '<?= base_url("auth/verify_login_otp") ?>',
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
