<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="authincation h-100 d-flex align-items-center" style="min-height:100vh;">
    <div class="container">
        <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
                    <div class="login-card">
                        <div class="login-card-body">
                                    <h4 class="login-title text-center mb-4">Log in your account</h4>
                                    <form method="POST" action="index.php">
                                        <div class="form-group">
                                            <label for="loginUser"><strong>Email:</strong></label>
                                            <input type="text" id="loginUser" name="loginUser" class="form-control" placeholder="Enter your email">
                                        </div>
                                        <div class="form-group password-field">
                                            <label for="loginPass"><strong>Password:</strong></label>
                                            <input type="password" id="loginPass" name="loginPass" class="form-control" placeholder="Enter your password">
                                            <button type="button" class="password-toggle" data-target="loginPass" aria-label="Toggle password visibility">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3.5"/></svg>
                                            </button>
                                        </div>
                                        <div class="d-flex justify-content-end mb-4">
                                            <a href="page-forgot-password.html" class="forgot-link">Forgot Password?</a>
                                        </div>
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-login btn-block">LOG IN</button>
                                        </div>
                                    </form>
                                    <script>
                                      document.addEventListener('DOMContentLoaded', function() {
                                        var toggles = document.querySelectorAll('.password-toggle');
                                        var eyeOpen = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3.5"/></svg>';
                                        var eyeClosed = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a20.5 20.5 0 0 1 5.06-6.06"/><path d="M1 1l22 22"/><path d="M9.53 9.53A3.5 3.5 0 0 0 14.47 14.47"/></svg>';

                                        toggles.forEach(function(toggle) {
                                          var target = document.getElementById(toggle.dataset.target);
                                          toggle.addEventListener('click', function() {
                                            if (target.type === 'password') {
                                              target.type = 'text';
                                              toggle.innerHTML = eyeClosed;
                                            } else {
                                              target.type = 'password';
                                              toggle.innerHTML = eyeOpen;
                                            }
                                          });
                                        });
                                      });
                                    </script>
                                    <div class="new-account mt-3">
                                        <p class="mb-0">Don’t have an account? <a class="text-primary" href="index.php?route=register">Sign Up</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>