// app.js
(function(){
  'use strict';

  angular.module('gmcaApp', ['ngRoute'])
    .config(['$routeProvider', function($routeProvider) {
      $routeProvider
        .when('/', {
          templateUrl: 'templates/home.html',
          controller: 'HomeCtrl',
          controllerAs: 'home'
        })
        .when('/form', {
          templateUrl: 'templates/form.html',
          controller: 'FormCtrl',
          controllerAs: 'form'
        })
        .when('/calculator', {
          templateUrl: 'templates/calculator.html',
          controller: 'CalcCtrl',
          controllerAs: 'calc'
        })
        .when('/about', {
          templateUrl: 'templates/about.html',
          controller: 'AboutCtrl',
          controllerAs: 'about'
        })
        .otherwise({ redirectTo: '/' });
    }])
    // run block to handle global mouse/keyboard/window events
    .run(['$rootScope', '$window', function($rootScope, $window) {
      $rootScope.footerText = 'Welcome to GMCA Website!';
      $rootScope.mousePos = 'X=0, Y=0';

      // mousemove updates
      angular.element($window).bind('mousemove', function(event){
        $rootScope.$applyAsync(function(){
          $rootScope.mousePos = 'X=' + event.clientX + ', Y=' + event.clientY;
        });
      });

      // keydown logging (demonstration)
      angular.element($window).bind('keydown', function(e){
        console.log('Key Down:', e.key);
      });

      // window load/resizes
      angular.element($window).bind('load', function(){
        console.log('Page loaded successfully');
        // avoid intrusive alert on SPA load; use console message
      });

      angular.element($window).bind('beforeunload', function(){
        // return string to prompt (browsers may ignore custom message)
        return 'Do you really want to leave?';
      });

    }]);

})();
