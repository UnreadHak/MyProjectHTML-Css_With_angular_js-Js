<section class="under-card Main_product" id="under-card" ng-controller="huh">
  <div class="card-product">
    <h1>សួរស្តីអ្នកទាំងអស់គ្នានេះជាគេហទំព័រកូនខ្មែរសម្រាប់លក់បន្លៃគ្រប់មុខ</br>
    ចូលរួមជាមួយយើងខ្ញុំឥឡូវនេះអ្នកនិងទទួលបាននូវបទពិសោធន៌ថ្មីៗ</h1>
  </div>
  <h1 class="heading"> បន្លៃ <span> សម្រាប់ស្លរ </span></h1>
  <div class="swiper product-slider">
    <div class="swiper-wrapper">
      <div class="swiper-slide" ng-repeat="item in products" ng-click="showDetail(item)">
        <div class="box">
          <img ng-src="{{item.image}}" alt="">
          <h3>{{item.name}}</h3>
          <div class="price">តម្លៃ{{item.price}}៛ / គីឡូ</div>
          <div class="star">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
          </div>
          <a href="" class="btn_save" ng-click="openOrder(item); $event.stopPropagation()">
            ទិញ
          </a>
        </div>
      </div>
      <div class="swiper-slide" ng-repeat="item in products" ng-click="showDetail(item)">
        <div class="box">
          <img ng-src="{{item.image}}" alt="">
          <h3>{{item.name}}</h3>
          <div class="price">តម្លៃ{{item.price}}៛ / គីឡូ</div>
          <div class="star">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
          </div>
          <a href="" class="btn_save" ng-click="openOrder(item); $event.stopPropagation()">
            ទិញ
          </a>
        </div>
      </div>
    </div>
    	<div class="swiper-button-next"></div>
    	<div class="swiper-button-prev"></div>
    	<div class="swiper-pagination"></div>
  </div>
    <div class="description-row">
        <div class="discription">
            <h1>នេះគឺជាមុខបន្លៃមកពីកូរ៉េ<br>សូមអញ្ជើញមើលហើយទិញឥឡូវនេះ</h1>
        </div>
        
        <div class="discriptions">
            <h1>បន្លៃថ្មីៗនិងស្រស់ៗនៅទីនេះ<br>សូមអញ្ជើញមើលហើយទិញឥឡូវនេះ</h1>
        </div>
    </div>
  <h1 class="heading"> បន្លែ <span> សម្រាប់បង់ </span></h1>
  <div class="swiper product-slider">
    <div class="swiper-wrapper">
      <div class="swiper-slide" ng-repeat="item in secondProducts" ng-click="showDetail(item)">
        <div class="box">
          <img ng-src="{{item.image}}" alt="">
          <h3>{{item.name}}</h3>
          <div class="price">តម្លៃ{{item.price}}៛ / គីឡូ</div>
          <div class="star">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
          </div>
          <a href="" class="btn_save" ng-click="openOrder(item); $event.stopPropagation()">
            ទិញ
          </a>
        </div>
      </div>
      <div class="swiper-slide" ng-repeat="item in secondProducts" ng-click="showDetail(item)">
        <div class="box">
          <img ng-src="{{item.image}}" alt="">
          <h3>{{item.name}}</h3>
          <div class="price">តម្លៃ{{item.price}}៛ / គីឡូ</div>
          <div class="star">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
          </div>
          <a href="" class="btn_save" ng-click="openOrder(item); $event.stopPropagation()">
            ទិញ
          </a>
        </div>
      </div>
    </div>
	    <div class="swiper-button-next"></div>
	    <div class="swiper-button-prev"></div>
	    <div class="swiper-pagination"></div>
  </div>

  <!-- detail-box1 -->
  <div class="detail-overlay" ng-show="activeProduct" ng-click="hideDetail()">
    <?php include("Detail_pages/".(isset($_GET["D"])?$_GET["D"]:"detial-content1").".php");?>
  </div>

  <!-- detail-box2 -->
  <div class="order-overlay" ng-show="showOrder" ng-click="closeOrder()">
    <?php include("Detail_pages/".(isset($_GET["D"])?$_GET["D"]:"detial-content2").".php");?>
  </div>

  <!-- detail-box3 -->
  <div class="myQR-overlay" ng-show="showQr" ng-click="closeQr()">
    <?php include("Detail_pages/".(isset($_GET["D"])?$_GET["D"]:"detial-content3").".php")?>
  </div>

</section>