<!-- Alerts -->
<?php if (isset($_GET['success']) || isset($_GET['fail']) || isset($_GET['status_updated'])): ?>
    <?php
        $alertType = 'warning';
        $alertMessage = 'Something went wrong.';

        if (isset($_GET['success'])) {
            switch ($_GET['success']){
             case '1':
            $alertType = 'success';
            $alertMessage = '✅ Offer letter sent successfully!';
            break;
            case '2':
                $alertType = 'success';
                $alertMessage = '✅ Onboarding form generated Successfully!';
                break;
            case '3':
                $alertType = 'success';
                $alertMessage = '✅ User successfully saved!';
                break;
            }
        } elseif (isset($_GET['fail'])) {
            switch ($_GET['fail']) {
                case '1':
                    $alertType = 'warning';
                    $alertMessage = '⚠️ Invalid Employee ID!';
                    break;
                case '2':
                    $alertType = 'warning';
                    $alertMessage = '⚠️ Employee or Offer Letter not found!';
                    break;
                case '3':
                    $alertType = 'danger';
                    $alertMessage = '❌ Email could not be sent. Mailer Error!';
                    break;
                case '4':
                    $alertType = 'danger';
                    $alertMessage = '❌ Something went wrong!';
                    break;
            }
        } elseif (isset($_GET['status_updated'])) {
            $alertType = 'success';
            $alertMessage = '✅ Employee status updated successfully!';
        }
    ?>
    <div class="alert alert-<?= $alertType ?>" role="alert">
        <?= $alertMessage ?>
    </div>
    <script>
        setTimeout(() => document.querySelector('.alert')?.remove(), 10000);
    </script>
<?php endif; ?>
