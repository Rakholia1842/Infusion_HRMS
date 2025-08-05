<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Custom Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <form id="formMetaStep" method="POST" action="../../../includes/build-form.php">
    <div class="bg-white p-4 rounded shadow-sm">
      <h4>📝 Form Metadata</h4>
      <div class="row mb-3">
        <div class="col-md-12">
          <label class="form-label">Form Title</label>
          <input type="text" name="title" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Description</label>
          <input type="text" name="description" class="form-control" required>
        </div>
      </div>
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Form Title</label>
          <input type="text" name="title" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Description</label>
          <input type="text" name="description" class="form-control" required>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-4">
          <label class="form-label">Submission Limit</label>
          <select name="submission_limit" class="form-select" required>
            <option value="single">Single Submission</option>
            <option value="multiple">Multiple Submissions</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Dashboard Notification</label>
          <select name="dashboard_notify" class="form-select">
          <option value="0" selected>No</option>  
          <option value="1">Yes</option>
            
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Enable Embed?</label>
          <select name="is_embed_enabled" class="form-select">
          <option value="0" selected>No</option>  
          <option value="1">Yes</option>
            
          </select>
        </div>
      </div>

      <hr>
      <h4>🎯 Target Audience</h4>
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">📤 For Response</label><br/>
          
          <label class="mt-2 fw-bold">Designations</label>
          <div id="responseDesignationCheckboxContainer"></div>
          
          <label class="mt-2 fw-bold">Departments</label>
          <div id="responseDepartmentCheckboxContainer"></div>
          <label class="mt-2 fw-bold">Public</label>
          <div class="form-check">
            
            <input class="form-check-input" type="checkbox" name="response_roles[]" value="1" id="resp_public">
            <label class="form-check-label" for="resp_public">Public Link</label>
          </div>
        </div>

        <div class="col-md-6">
          <label class="form-label">👀 View Only (Viewer Roles)</label><br/>
          <label class="fw-bold">Designations</label>
            <div id="viewerDesignationCheckboxContainer"></div>
          <label class="mt-2 fw-bold">Departments</label>
          <div id="viewerDepartmentCheckboxContainer"></div> 
        </div>
      </div>

      <div class="text-end mt-4">
        <button type="submit" class="btn btn-primary">Next → Build Form</button>
      </div>
    </div>
  </form>
</div>
</body>
</html>
