// js/controllers.js
angular.module('gmcaApp')
angular.module('gmcaApp')
.controller('MainCtrl', function () {
  const vm = this;

  // default view
  vm.view = 'home';

  // people data
  vm.people = [
    {
      name: 'Nisha Baghel',
      roll: '125GMCA59',
      file: 'nisha.jpg'
    },
    {
      name: 'Hetvi Patel',
      roll: '25GMCA24',
      file: 'hetvi.jpg'
    },
    {
      name: 'Ridhi Shah',
      roll: '25GMCA59',
      file: 'ridhi.jpg'
    }
  ];

  vm.selectedPerson = null;

  // change view
  vm.show = function (page) {
    vm.view = page;
  };

  // click image
  vm.showDetails = function (person) {
    vm.selectedPerson = person;
    vm.view = 'profile';
  };
});

angular.module('gmcaApp')
.controller('HomeCtrl', ['$scope', function($scope) {
  // Keep HomeCtrl lightweight in case you're using it for home-specific logic.
  // Note: contact handling is done in MainCtrl so the HTML doesn't need changes.
  const vm = this;
  vm.info = {
    // add any home-specific state here if needed
  };
}])

.controller('FormCtrl', ['$scope', function($scope) {
  const vm = this;

  vm.issue = {};

  vm.clear = function(form) {
    vm.issue = {};
    if (form) {
      form.$setPristine();
      form.$setUntouched();
    }
  };
   vm.checkDate = function(form) {
    if (!vm.issue.issuedate || !vm.issue.returndate) return;

    const issue = new Date(vm.issue.issuedate);
    const ret = new Date(vm.issue.returndate);

    if (ret <= issue) {
      form.returndate.$setValidity('dateOrder', false);
    } else {
      form.returndate.$setValidity('dateOrder', true);
    }
  };

  vm.submit = function(form) {
    if (!form || form.$invalid) {
      angular.forEach(form, f => f && f.$setTouched && f.$setTouched());
      return;
    }

    vm.clear(form);
  };
}])


angular.module('gmcaApp')
.controller('CalculatorCtrl', ['$document', '$scope', '$timeout',
  function ($document, $scope, $timeout) {

  var vm = this;
  vm.display = "";

  vm.append = function (val) {
    vm.display += val;
  };

  vm.clear = function () {
    vm.display = "";
  };

  vm.backspace = function () {
    vm.display = vm.display.slice(0, -1);
  };

  vm.calculate = function () {
    try {
      vm.display = eval(vm.display).toString();
    } catch (e) {
      vm.display = "Error";
    }
  };

  function keyHandler(e) {

    // 🚫 ignore typing inside inputs (forms)
    const tag = e.target.tagName;
    if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') {
      return;
    }

    const key = e.key;

    $timeout(function () {

      // numbers
      if (/^[0-9]$/.test(key)) {
        vm.append(key);
      }

      // operators
      if (['+', '-', '*', '/', '.'].includes(key)) {
        vm.append(key);
      }

      // Enter
      if (key === 'Enter') {
        e.preventDefault();
        vm.calculate();
      }

      // Backspace
      if (key === 'Backspace') {
        e.preventDefault();
        vm.backspace();
      }

      // Escape
      if (key === 'Escape') {
        vm.clear();
      }

    });
  }

  // attach
  $document.on('keydown', keyHandler);

  // cleanup
  $scope.$on('$destroy', function () {
    $document.off('keydown', keyHandler);
  });

}]);


angular.module('gmcaApp')
.controller('AboutCtrl', function () {
  var vm = this;

  vm.text1 =
        "Government MCA College (Maninagar) helps students realize their potential for growth and success through innovative instruction in a nurturing, diverse environment. Students achieve their career and personal goals, strengthening the region's social and economic vibrancy. Strong local and global partnerships with business, industry, labor and the public make the college a respected contributor to community vitality"

  vm.text2 =
          "Government MCA College (Maninagar) helps students realize their potential for growth and success through innovative instruction in a nurturing, diverse environment. Students achieve their career and personal goals, strengthening the region's social and economic vibrancy. Strong local and global partnerships with business, industry, labor and the public make the college a respected contributor to community vitality"

  
});

angular.module('gmcaApp')
.controller('AuthCtrl', function () {

  const vm = this;
  vm.user = {};

  vm.login = function (form) {
    if (form.$valid) {
      alert("Login Successful");
      vm.user = {};
      form.$setPristine();
      form.$setUntouched();
    }
  };

  vm.register = function (form) {
    if (form.$valid) {
      alert("Registration Successful");
      vm.user = {};
      form.$setPristine();
      form.$setUntouched();
    }
  };

});
