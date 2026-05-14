<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="authincation h-100 d-flex align-items-center" style="min-height:100vh; background: #f3f5fb;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="register-card">
                    <div class="register-header">
                        <h3 class="mb-0">LGU Registration</h3>
                    </div>
                    <div class="register-body">
                        <form method="POST" action="index.php?route=register-lgu" id="lguRegistrationForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="lguOfficeName">Local Government Unit Office Name:</label>
                                        <input type="text" id="lguOfficeName" name="lguOfficeName" class="form-control" placeholder="Enter LGU office name">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="lguPersonnelEmail">Local Government Unit Personnel Email Address:</label>
                                        <input type="email" id="lguPersonnelEmail" name="lguPersonnelEmail" class="form-control" placeholder="Enter personnel email address">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="lguPhone">Local Government Unit Phone Number:</label>
                                        <input type="text" id="lguPhone" name="lguPhone" class="form-control" placeholder="Enter phone number">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="lguProvince">Local Government Unit Province:</label>
                                        <select id="lguProvince" name="lguProvince" class="form-control custom-select">
                                            <option value="">-- select province --</option>
                                            <option value="negros-occidental">Negros Occidental</option>
                                        </select>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="lguDepartment">Local Government Unit Department / Office:</label>
                                        <select id="lguDepartment" name="lguDepartment" class="form-control custom-select">
                                            <option value="">-- select department / office --</option>
                                            <option value="disaster-management">Disaster Management Office</option>
                                            <option value="public-safety">Public Safety Office</option>
                                            <option value="information-technology">Information Technology Office</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="lguIdentifier">Unique Identifier for each LGU User Record (PK):</label>
                                        <input type="text" id="lguIdentifier" name="lguIdentifier" class="form-control" placeholder="Enter unique identifier">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="lguOfficeType">Local Government Unit Office Type:</label>
                                        <select id="lguOfficeType" name="lguOfficeType" class="form-control custom-select">
                                            <option value="">-- select office type --</option>
                                            <option value="municipal">Municipal Office</option>
                                            <option value="city">City Office</option>
                                            <option value="provincial">Provincial Office</option>
                                        </select>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="lguOfficialEmail">Local Government Unit Official Email Address:</label>
                                        <input type="email" id="lguOfficialEmail" name="lguOfficialEmail" class="form-control" placeholder="Enter official email address">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="lguRegion">Local Government Unit Region:</label>
                                        <select id="lguRegion" name="lguRegion" class="form-control custom-select">
                                            <option value="">-- select region --</option>
                                            <option value="region-vi">Region VI</option>
                                        </select>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="lguPosition">Local Government Unit Position / Role:</label>
                                        <input type="text" id="lguPosition" name="lguPosition" class="form-control" placeholder="Enter position / role">
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center mt-4">
                                <button type="submit" name="createAccount" value="lgu" class="btn btn-register">Create Account</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
