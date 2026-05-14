<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="authincation h-100 d-flex align-items-center" style="min-height:100vh; background: #f3f5fb;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="register-card">
                    <div class="register-header">
                        <h3 class="mb-0">Registration</h3>
                    </div>
                    <div class="register-body">
                        <form method="POST" action="index.php?route=register" id="registrationForm">
                            <input type="hidden" name="registrationStep" value="step1">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="firstName">First Name:</label>
                                        <input type="text" id="firstName" name="firstName" class="form-control" placeholder="First Name" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="lastName">Last Name:</label>
                                        <input type="text" id="lastName" name="lastName" class="form-control" placeholder="Last Name" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="middleInitial">Middle Initial:</label>
                                        <input type="text" id="middleInitial" name="middleInitial" class="form-control" placeholder="Middle Initial" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="emailAddress">Email Address:</label>
                                        <input type="email" id="emailAddress" name="emailAddress" class="form-control" placeholder="Email Address" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="phoneNumber">Phone Number:</label>
                                        <input type="text" id="phoneNumber" name="phoneNumber" class="form-control" placeholder="Phone Number" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="dateOfBirth">Date of Birth:</label>
                                        <input type="date" id="dateOfBirth" name="dateOfBirth" class="form-control" placeholder="Date of Birth" required>
                                    </div>
                                    <div class="form-group mb-3 password-field">
                                        <label for="password">Password:</label>
                                        <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
                                        <button type="button" class="password-toggle" data-target="password" aria-label="Toggle password visibility">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3.5"/></svg>
                                        </button>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="region">Choose Region:</label>
                                        <select id="region" name="region" class="form-control custom-select" required>
                                            <option value="">-- select --</option>
                                            <option value="negros-occidental-region6">Negros Occidental → Region VI</option>
                                        </select>
                                    </div>
                                    <div class="form-group mb-3 password-field">
                                        <label for="confirmPassword">Confirm Password:</label>
                                        <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" placeholder="Confirm Password" required>
                                        <button type="button" class="password-toggle" data-target="confirmPassword" aria-label="Toggle password visibility">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3.5"/></svg>
                                        </button>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="accountType">Account Type:</label>
                                        <select id="accountType" name="accountType" class="form-control custom-select">
                                            <option value="public">Public User</option>
                                            <option value="lgu">Local Goverment Unit User</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <button type="submit" id="btnCreateAccount" name="createAccount" value="public" class="btn btn-register">Create Account</button>
                                <button type="button" id="btnNextStep" class="btn btn-next" style="display:none;">Next</button>
                            </div>
                        </form>
                        <div id="registrationError" class="alert alert-danger" style="display:none; margin-top:1rem;"></div>
                        <script>
                          document.addEventListener('DOMContentLoaded', function() {
                            var accountType = document.getElementById('accountType');
                            var createButton = document.getElementById('btnCreateAccount');
                            var nextButton = document.getElementById('btnNextStep');
                            var registrationForm = document.getElementById('registrationForm');
                            var errorContainer = document.getElementById('registrationError');

                            function updateActionButtons() {
                              if (accountType.value === 'lgu') {
                                createButton.disabled = true;
                                createButton.classList.add('btn-disabled');
                                nextButton.style.display = 'inline-flex';
                              } else {
                                createButton.disabled = false;
                                createButton.classList.remove('btn-disabled');
                                nextButton.style.display = 'none';
                              }
                            }

                            function showError(message) {
                              errorContainer.textContent = message;
                              errorContainer.style.display = 'block';
                            }

                            function hideError() {
                              errorContainer.textContent = '';
                              errorContainer.style.display = 'none';
                            }

                            function validateRegistrationFields() {
                              var requiredFields = [
                                'firstName',
                                'lastName',
                                'middleInitial',
                                'emailAddress',
                                'phoneNumber',
                                'dateOfBirth',
                                'password',
                                'confirmPassword',
                                'region'
                              ];

                              for (var i = 0; i < requiredFields.length; i++) {
                                var field = document.getElementById(requiredFields[i]);
                                if (!field || !field.value.trim()) {
                                  return false;
                                }
                              }
                              return true;
                            }

                            accountType.addEventListener('change', function() {
                              hideError();
                              updateActionButtons();
                            });

                            nextButton.addEventListener('click', function() {
                              hideError();
                              if (!validateRegistrationFields()) {
                                showError('Please complete all required fields before proceeding to the LGU registration step.');
                                return;
                              }

                              if (registrationForm.password.value !== registrationForm.confirmPassword.value) {
                                showError('Passwords do not match.');
                                return;
                              }

                              registrationForm.action = 'index.php?route=register-lgu';
                              registrationForm.submit();
                            });

                            var toggleButtons = document.querySelectorAll('.password-toggle');
                            var eyeOpen = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3.5"/></svg>';
                            var eyeClosed = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a20.5 20.5 0 0 1 5.06-6.06"/><path d="M1 1l22 22"/><path d="M9.53 9.53A3.5 3.5 0 0 0 14.47 14.47"/></svg>';

                            toggleButtons.forEach(function(toggle) {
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

                            updateActionButtons();
                          });
                        </script>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
