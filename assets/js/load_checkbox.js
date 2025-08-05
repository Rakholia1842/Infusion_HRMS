document.addEventListener('DOMContentLoaded', () => {
  // Load Designations into both response & viewer sections
  fetch('../includes/api/get_designations.php')
    .then(res => res.json())
    .then(data => {
      loadCheckboxes(data, '#responseDesignationCheckboxContainer', 'response_designations');
      loadCheckboxes(data, '#viewerDesignationCheckboxContainer', 'viewer_designations');
    });

  // Load Departments into both response & viewer sections
  fetch('../includes/api/get_departments.php')
    .then(res => res.json())
    .then(data => {
      loadCheckboxes(data, '#responseDepartmentCheckboxContainer', 'response_departments');
      loadCheckboxes(data, '#viewerDepartmentCheckboxContainer', 'viewer_departments');
    });

  // Generic function to inject checkbox list
  function loadCheckboxes(items, containerSelector, inputName) {
    const container = document.querySelector(containerSelector);
    if (!container) return;

    container.innerHTML = ''; // Clear old content

    items.forEach((item, index) => {
      const wrapper = document.createElement('div');
      wrapper.className = 'form-check';

      const checkbox = document.createElement('input');
      checkbox.type = 'checkbox';
      checkbox.className = 'form-check-input';
      checkbox.name = `${inputName}[]`;
      checkbox.value = item.title || item.name;
      checkbox.id = `${inputName}_${index}`;

      const label = document.createElement('label');
      label.className = 'form-check-label';
      label.htmlFor = checkbox.id;
      label.textContent = item.title || item.name; // use 'title' for designations, 'name' for departments

      wrapper.appendChild(checkbox);
      wrapper.appendChild(label);
      container.appendChild(wrapper);
    });
  }
});
