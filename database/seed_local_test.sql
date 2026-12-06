-- LOCAL TEST DATA ONLY. Never load into production.
-- Test sign-ins (local database only):
--   Admin: admin@hrms.test / LocalAdmin#2026
--   HR: hr@hrms.test / LocalHr#2026
--   Sales: sales@hrms.test / LocalSales#2026

INSERT INTO departments (id, name) VALUES (1,'Admin'),(2,'HR'),(3,'Sales');
INSERT INTO designations (id, title) VALUES (1,'Manager'),(2,'HR Executive'),(3,'Sales Executive');
INSERT INTO users (uid, name, email, password, role, department, status) VALUES ('emp_testadmin', 'Test Admin', 'admin@hrms.test', '$2y$12$StjV.cV2l5J5kRlB4QWpSuWaIH2py0nq6PqUYNxGxDdyedwMa.TOC', 'Manager', 'Admin', 'active');
INSERT INTO users (uid, name, email, password, role, department, status) VALUES ('emp_testhr', 'Test HR', 'hr@hrms.test', '$2y$12$CkOVpq8eNnnud5ryY/8vMOgw9GAl7n0GEnX4DMwmOtmxgeBGbyETS', 'HR Executive', 'HR', 'active');
INSERT INTO users (uid, name, email, password, role, department, status) VALUES ('emp_testsales', 'Test Sales', 'sales@hrms.test', '$2y$12$htzlqyQFUIQ7zYjE0nQQCOSdbNawdzG2RvF2JwXTUDvMRDXwHNrlm', 'Sales Executive', 'Sales', 'active');
INSERT INTO offer_templates (name, version, html, is_active, created_by) VALUES ('Standard offer', '1.0', '<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Offer Letter - InfusionBI</title>
  <style>
    body {
      font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;
     }
     
 .letter-container {
  position: relative;
  background: #fff;
  padding: 40px;
  overflow: hidden;
}

.letter-container::before {
  content: "";
  background: url(\'https://infusionbi.com/wp-content/uploads/2024/03/logo.png\') repeat;
  opacity: 22;
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 0;
  background-size: 100px; /* Adjust size as needed */
  pointer-events: none;
}

.letter-container * {
  position: relative;
  z-index: 1;
}

    .header {
      text-align: center;
      border-bottom: 2px solid #3a7bd5;
      padding-bottom: 10px;
      margin-bottom: 30px;
    }
    .header img {
      max-width: 200px;
      height: auto;
    }
    .header h2 {
      margin: 10px 0 0;
      font-size: 24px;
      color: #4b0082;
    }
    .header p {
      font-size: 18px;
      font-weight: bold;
    }
    p {
      font-size: 16px;
      margin-bottom: 20px;
    }

    strong {
      color: #000;
    }

    .footer {
      margin-top: 50px;
      font-size: 15px;
      line-height: 1.4;
      border-top: 1px solid #ccc;
      padding-top: 20px;
      color: #444;
    }

    .footer a {
      color: #3a7bd5;
      text-decoration: none;
    }

    .footer a:hover {
      text-decoration: underline;
    }

    @media print {
      body {
        background: white;
        padding: 0;
      }
      .letter-container {
        box-shadow: none;
        border: none;
        margin: 0;
        padding: 0;
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="letter-container">
    <div class="header">
      <img src="https://infusionbi.com/wp-content/uploads/2024/03/IBI.png" alt="Infusion Business Intelligence Logo">
      <h2>Infusion Business Intelligence Pvt. Ltd</h2>
      <p>OFFER LETTER</p>
    </div>

    <p>Dear [EMPLOYEE_NAME],</p>

    <p>Infusion Business Intelligence is excited to bring you on board as <strong>[DESIGNATION]</strong> in our <strong>[DEPARTMENT]</strong> department.</p>

    <p>We’re just a few formalities away from getting down to work. Please take the time to review our formal offer. It includes important details about your compensation, benefits, and the terms and conditions of your anticipated employment with Infusion Business Intelligence.</p>
    
    <p>Infusion Business Intelligence is offering a <strong>[EMPLOYMENT_TYPE]</strong> position for you as <strong>[DESIGNATION]</strong>, starting on <strong>[START_DATE]</strong> at <strong>[Location]</strong>.</p>

    <p>[TENURE]</p>
    
    <p>In this position, Infusion Business Intelligence is offering to start you at a pay rate of Rs. <strong>[SALARY]</strong> per year. You will be paid on a monthly basis, starting <strong>[START_DATE]</strong>.</p>

    <p>Please indicate your agreement with these terms and accept this offer by signing and dating this agreement within a week.</p>

    <p>We are confident you will be an excellent addition to our team.</p>

    <div class="footer">
      Warm regards,<br>
      Hunney Kumari || HR Team<br>
      <a href="mailto:hr@infusionbi.com">hr@infusionbi.com</a><br>
      <a href="https://infusionbi.com" target="_blank">Infusion Business Intelligence Pvt. Ltd</a>
    </div>
  </div>
</body>
</html>
', 1, 'emp_testadmin');
