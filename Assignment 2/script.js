/* Client-side validation and small UI interactions for CampusDesk. */
(function ($) {
    'use strict';

    if (!$) {
        return;
    }

    $(function () {
        const $form = $('#registrationForm');
        const maxPhotoBytes = 2 * 1024 * 1024;
        const allowedPhotoTypes = ['image/jpeg', 'image/png', 'image/webp'];

        function showError(fieldName, message) {
            const $field = $('#' + fieldName);
            const $error = $('#error-' + fieldName);
            $field.addClass('is-invalid').attr('aria-invalid', 'true');
            $error.text(message);
        }

        function clearError(fieldName) {
            $('#' + fieldName).removeClass('is-invalid').removeAttr('aria-invalid');
            $('#error-' + fieldName).text('');
        }

        function validateField(fieldName) {
            const element = document.getElementById(fieldName);
            if (!element) return true;

            const value = String($(element).val() || '').trim();
            let message = '';

            if (element.required && value === '') {
                message = 'This field is required.';
            } else if (value !== '') {
                switch (fieldName) {
                    case 'full_name':
                        if (value.length < 2 || value.length > 90) message = 'Enter a name between 2 and 90 characters.';
                        break;
                    case 'date_of_birth': {
                        const chosen = new Date(value + 'T00:00:00');
                        const today = new Date();
                        today.setHours(23, 59, 59, 999);
                        if (Number.isNaN(chosen.getTime()) || chosen > today) message = 'Enter a valid date that is not in the future.';
                        break;
                    }
                    case 'email':
                        if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) message = 'Enter a valid email address.';
                        break;
                    case 'mobile':
                        if (!/^\d{10}$/.test(value)) message = 'Enter exactly 10 digits.';
                        break;
                    case 'pincode':
                        if (!/^\d{6}$/.test(value)) message = 'Enter exactly 6 digits.';
                        break;
                    case 'semester':
                        if (!/^(?:[1-9]|10)$/.test(value)) message = 'Select a valid semester.';
                        break;
                    case 'score_value': {
                        const scoreType = $('#score_type').val();
                        const max = scoreType === 'cgpa' ? 10 : 100;
                        const number = Number(value);
                        if (!scoreType) message = 'Choose the score format first.';
                        else if (!Number.isFinite(number) || number < 0 || number > max) {
                            message = scoreType === 'cgpa' ? 'CGPA must be between 0 and 10.' : 'Percentage must be between 0 and 100.';
                        }
                        break;
                    }
                    case 'reason':
                        if (value.length < 10 || value.length > 1000) message = 'Enter between 10 and 1,000 characters.';
                        break;
                    case 'address':
                        if (value.length > 250) message = 'Address must be 250 characters or fewer.';
                        break;
                }
            }

            if (message) {
                showError(fieldName, message);
                return false;
            }
            clearError(fieldName);
            return true;
        }

        const fieldNames = [
            'full_name', 'date_of_birth', 'gender', 'email', 'mobile', 'address',
            'city', 'state', 'pincode', 'usn', 'college', 'course', 'semester',
            'qualification', 'score_type', 'score_value', 'reason'
        ];

        if ($form.length) {
            $form.on('blur change', 'input, select, textarea', function () {
                if (this.id && fieldNames.includes(this.id)) validateField(this.id);
            });

            $form.on('input', 'input, textarea', function () {
                if (this.id && $(this).hasClass('is-invalid')) validateField(this.id);
            });

            $('#score_type').on('change', function () {
                const max = this.value === 'cgpa' ? '10' : '100';
                $('#score_value').attr('max', max).attr('placeholder', this.value === 'cgpa' ? 'Enter CGPA (0–10)' : 'Enter percentage (0–100)');
                $('#score-hint').text(this.value === 'cgpa' ? 'Enter a value from 0 to 10.' : 'Enter a value from 0 to 100.');
                if ($('#score_value').val() !== '') validateField('score_value');
            });

            $('#profile_photo').on('change', function () {
                const file = this.files && this.files[0];
                const $preview = $('#photoPreview');
                if (!file) {
                    $('#fileName').text('No file selected');
                    $preview.attr('src', '').prop('hidden', true);
                    $('#error-profile_photo').text('');
                    return;
                }
                if (!allowedPhotoTypes.includes(file.type)) {
                    $('#error-profile_photo').text('Choose a JPG, PNG or WEBP photograph.');
                    this.value = '';
                    $preview.prop('hidden', true);
                    $('#fileName').text('No file selected');
                    return;
                }
                if (file.size > maxPhotoBytes) {
                    $('#error-profile_photo').text('Photograph must be 2 MB or smaller.');
                    this.value = '';
                    $preview.prop('hidden', true);
                    $('#fileName').text('No file selected');
                    return;
                }
                $('#error-profile_photo').text('');
                $('#fileName').text(file.name + ' · ' + (file.size / 1024).toFixed(0) + ' KB');
                const reader = new FileReader();
                reader.onload = function (event) {
                    $preview.attr('src', event.target.result).prop('hidden', false);
                };
                reader.readAsDataURL(file);
            });

            $form.on('submit', function (event) {
                let valid = true;
                fieldNames.forEach(function (name) {
                    if (!validateField(name)) valid = false;
                });
                if ($('#profile_photo')[0].files.length) {
                    const file = $('#profile_photo')[0].files[0];
                    if (!allowedPhotoTypes.includes(file.type) || file.size > maxPhotoBytes) {
                        $('#error-profile_photo').text('Use a JPG, PNG or WEBP image up to 2 MB.');
                        valid = false;
                    }
                }
                if (!valid) {
                    event.preventDefault();
                    const $firstInvalid = $('.is-invalid').first();
                    if ($firstInvalid.length) {
                        $('html, body').animate({ scrollTop: $firstInvalid.offset().top - 120 }, 250);
                        $firstInvalid.trigger('focus');
                    }
                }
            });

            $form.on('reset', function (event) {
                event.preventDefault();
                this.querySelectorAll('input:not([type="file"]), textarea, select').forEach(function (control) {
                    if (control.tagName === 'SELECT') control.selectedIndex = 0;
                    else control.value = '';
                    $(control).removeClass('is-invalid').removeAttr('aria-invalid');
                });
                this.querySelectorAll('.field-error').forEach(function (error) { error.textContent = ''; });
                $('#profile_photo').val('');
                $('#fileName').text('No file selected');
                $('#photoPreview').attr('src', '').prop('hidden', true);
                $('#score_value').attr('max', '100').attr('placeholder', 'Choose score format first');
                $('#score-hint').text('Enter a value from 0 to 100 (percentage) or 0 to 10 (CGPA).');
            });
        }

        $('#printButton').on('click', function () {
            window.print();
        });

        $('#currentYear').text(new Date().getFullYear());
    });
})(window.jQuery);
