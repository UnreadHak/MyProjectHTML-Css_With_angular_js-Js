var app = angular.module("pro", []);

app.controller("huh", function($scope) {

    // example product (you can duplicate later)
    $scope.products = [
        {
            name: "ស្ពៃក្តោប",
            image: "images/Productimg1.jpg",
            price: 6700,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "ត្រសក់",
            image: "images/Productimg2.jpg",
            price: 3800,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "ត្រប់ក្តគោរ",
            image: "images/Productimg3.jpg",
            price: 7500,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "ពោតបារាំង",
            image: "images/Productimg4.jpg",
            price: 6800,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "ប៉ែងបោះខ្ចី",
            image: "images/Productimg5.jpg",
            price: 5000,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "ខាត់ណា",
            image: "images/Productimg6.jpg",
            price: 2500,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "ការ៉ុត",
            image: "images/Productimg7.jpg",
            price: 12000,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "ប៉េងបោះទុំ",
            image: "images/Productimg8.jpg",
            price: 15000,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "ខ្ទឹមបារាំង",
            image: "images/Productimg9.jpg",
            price: 15000,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "ត្រយោងចេក",
            image: "images/Productimg10.jpg",
            price: 15000,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        }
    ];
    $scope.secondProducts = [
        {
            name: "ល្ហុងទម",
            image: "images/Productimg11.jpg",
            price: 7800,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "កូនស្ពៃ",
            image: "images/Productimg12.jpg",
            price: 5600,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "ខ្ទឹម",
            image: "images/Productimg13.jpg",
            price: 10000,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "ខ្ទឹមបារាំង",
            image: "images/Productimg14.jpg",
            price: 2800,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "ខ្ទឹមសរ",
            image: "images/Productimg15.jpg",
            price: 8900,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "ខ្ជាយ",
            image: "images/Productimg16.jpg",
            price: 13000,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "ទំពាំង",
            image: "images/Productimg17.jpg",
            price: 6500,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "ត្រប់",
            image: "images/Productimg18.jpg",
            price: 10000,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "សណ្តែក",
            image: "images/Productimg19.jpg",
            price: 10000,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        },
        {
            name: "ននោងខ្ចី",
            image: "images/Productimg20.jpg",
            price: 10000,
            description: "Premium fresh green cabbage sourced from trusted farms. Rich in vitamins C & K, supports digestion and immunity."
        }
    ];
    // show detail (TOP-RIGHT)
    $scope.showDetail = function(item){
        $scope.activeProduct = item;
    };

    $scope.hideDetail = function(){
        $scope.activeProduct = null;
    };

    $scope.showOrder = false;
    $scope.orderProduct = null;

    $scope.openOrder = function(item){
      $scope.orderProduct = item;
      $scope.showOrder = true;
    };

    $scope.closeOrder = function(){
      $scope.showOrder = false;
    };

    $scope.showQr= false;

    $scope.openQR = function(Qr){
     $scope.showQr = true;
    };

    $scope.closeQr = function(){
     $scope.showQr = false;
    }
});


app.controller("loginController", function($scope){

    $scope.showRegister = false;

    $scope.openRegister = function(){
        $scope.showRegister = true;
    };

    $scope.closeRegister = function(){
        $scope.showRegister = false;
    };

});