document.addEventListener('DOMContentLoaded', () => {
   // Load Designations
  fetch('../includes/api/get_designations.php')
    .then(res => res.json())
    .then(data => {
      const select = document.querySelector('select[name="designation"]');
      if (!select) return;
      select.innerHTML = '<option disabled selected>Select Designation</option>';
      data.forEach(name => {
        const option = document.createElement('option');
        option.value = name.title;
        option.textContent = name.title;
        select.appendChild(option);
      });
    });
 
 
 
  // Load Departments
  fetch('../includes/api/get_departments.php')
    .then(res => res.json())
    .then(data => {
      const select = document.querySelector('select[name="department"]');
      if (!select) return;
      select.innerHTML = '<option disabled selected>Select Department</option>';
      data.forEach(name => {
        const option = document.createElement('option');
        option.value = name.name;
        option.textContent = name.name;
        select.appendChild(option);
      });
    });


});
