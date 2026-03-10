<div class="detail-card" ng-click="$event.stopPropagation()">
    <img ng-src="{{activeProduct.image}}" alt="">
    <h2>{{activeProduct.name}}</h2>
    <p>{{activeProduct.description}}</p>

    <button ng-click="hideDetail()">បិទ</button>
</div>