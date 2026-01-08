<div class="container_fome">
  <h3>Student Profile</h3>

  <div style="text-align:center">
    <img ng-src="image/{{main.selectedPerson.file}}"
         style="width:120px;border-radius:10px;border:2px solid orange">
  </div>

  <p><strong>Name:</strong> {{main.selectedPerson.name}}</p>
  <p><strong>Roll No:</strong> {{main.selectedPerson.roll}}</p>

  <div style="text-align:center;margin-top:20px">
    <button ng-click="main.show('home')">Back</button>
  </div>
</div>
