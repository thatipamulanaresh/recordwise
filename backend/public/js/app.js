/**
 * ANTIGRAVITY PLATFORM JS (app.js)
 * Pure Vanilla JavaScript · No Frameworks
 */

document.addEventListener('DOMContentLoaded', function () {
  
  // 1. Dynamic Login Tab Switching
  const loginTabs = document.querySelectorAll('.login-tab');
  if (loginTabs.length > 0) {
    loginTabs.forEach(tab => {
      tab.addEventListener('click', function () {
        loginTabs.forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        
        const paneId = this.dataset.tab;
        document.querySelectorAll('.login-pane').forEach(pane => {
          pane.classList.remove('active');
        });
        
        const activePane = document.getElementById(paneId + '-pane');
        if (activePane) {
          activePane.classList.add('active');
        }
        
        // Update hidden field for POST request
        const hiddenType = document.getElementById('login_type_field');
        if (hiddenType) {
          hiddenType.value = paneId;
        }
      });
    });
  }

  // 2. Interactive Accordions (Student Details View)
  const accordionHeaders = document.querySelectorAll('.accordion-header');
  if (accordionHeaders.length > 0) {
    accordionHeaders.forEach(header => {
      header.addEventListener('click', function () {
        const content = this.nextElementSibling;
        const arrow = this.querySelector('.accordion-arrow');
        
        if (content.style.display === 'block') {
          content.style.display = 'none';
          if (arrow) arrow.style.transform = 'rotate(0deg)';
        } else {
          content.style.display = 'block';
          if (arrow) arrow.style.transform = 'rotate(180deg)';
        }
      });
    });
  }

  // 3. Health Record: Real-time BMI Auto-computation
  const heightInput = document.getElementById('height_cm');
  const weightInput = document.getElementById('weight_kg');
  const bmiDisplay = document.getElementById('bmi_display');
  
  if (heightInput && weightInput && bmiDisplay) {
    function calculateBmi() {
      const height = parseFloat(heightInput.value);
      const weight = parseFloat(weightInput.value);
      
      if (height && weight && height > 0) {
        const heightMeters = height / 100.0;
        const bmi = (weight / (heightMeters * heightMeters)).toFixed(1);
        bmiDisplay.value = bmi;
      } else {
        bmiDisplay.value = '';
      }
    }
    
    heightInput.addEventListener('input', calculateBmi);
    weightInput.addEventListener('input', calculateBmi);
  }

  // 4. Academic Record: Real-time Grade Display
  const marksScoredInput = document.getElementById('marks_scored');
  const marksTotalInput = document.getElementById('marks_total');
  const gradeDisplay = document.getElementById('grade_display');
  
  if (marksScoredInput && marksTotalInput && gradeDisplay) {
    function calculateGrade() {
      const scored = parseFloat(marksScoredInput.value);
      const total = parseFloat(marksTotalInput.value);
      
      if (!isNaN(scored) && !isNaN(total) && total > 0) {
        const pct = (scored / total) * 100;
        let grade = 'F';
        
        if (pct >= 90.0) grade = 'A+';
        else if (pct >= 80.0) grade = 'A';
        else if (pct >= 65.0) grade = 'B';
        else if (pct >= 50.0) grade = 'C';
        else if (pct >= 35.0) grade = 'D';
        
        gradeDisplay.value = grade + ' (' + pct.toFixed(0) + '%)';
      } else {
        gradeDisplay.value = '';
      }
    }
    
    marksScoredInput.addEventListener('input', calculateGrade);
    marksTotalInput.addEventListener('input', calculateGrade);
  }
});

// 5. Chart.js Setup for Officer Dashboard
// Called globally or from inline dashboard scripts
window.initOfficerCharts = function (genderData, schoolData) {
  
  // A. Gender Ratio Doughnut Chart
  const genderCtx = document.getElementById('genderRatioChart');
  if (genderCtx) {
    new Chart(genderCtx, {
      type: 'doughnut',
      data: {
        labels: ['Male', 'Female', 'Other'],
        datasets: [{
          data: [genderData.male || 0, genderData.female || 0, genderData.other || 0],
          backgroundColor: ['#4F8EF7', '#2DD4BF', '#F59E0B'],
          borderColor: '#111520',
          borderWidth: 2
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              color: '#E8EAF2',
              font: { family: 'DM Sans', size: 12 }
            }
          }
        }
      }
    });
  }

  // B. School-wise Student Count Bar Chart
  const schoolCtx = document.getElementById('schoolCountChart');
  if (schoolCtx) {
    const schoolLabels = Object.keys(schoolData);
    const schoolCounts = Object.values(schoolData);
    
    new Chart(schoolCtx, {
      type: 'bar',
      data: {
        labels: schoolLabels,
        datasets: [{
          label: 'Total Students',
          data: schoolCounts,
          backgroundColor: '#4F8EF7',
          borderColor: '#1E2840',
          borderWidth: 1,
          borderRadius: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        },
        scales: {
          y: {
            grid: { color: '#1E2840' },
            ticks: { color: '#7A82A0', font: { family: 'DM Sans' } }
          },
          x: {
            grid: { display: false },
            ticks: { color: '#7A82A0', font: { family: 'DM Sans' } }
          }
        }
      }
    });
  }
};
