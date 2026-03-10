<div class="order-card" ng-click="$event.stopPropagation()">

    <h2>បំពេញព័ត៌មានទិញ</h2>

    <form>
      <div class="input-group">
        <label>ឈ្មោះអតិថិជន</label>
        <input type="text" placeholder="បញ្ចូលឈ្មោះ" required>
      </div>

      <div class="input-group">
        <label>លេខទូរស័ព្ទ</label>
        <input type="tel" placeholder="095 628 498">
      </div>

      <div class="input-group">
        <label>អាសយដ្ឋាន</label>
        <textarea placeholder="ភូមិ / សង្កាត់ / ខណ្ឌ / រាជធានី / ខេត្ត"></textarea>
      </div>

      <div class="order-product">
        <img ng-src="{{orderProduct.image}}">
        <div class="des">
          <h2>{{orderProduct.name}}</h2>
          <p>តំម្លៃ {{orderProduct.price}}៛</p>
        </div>
      </div>

      <div class="order-actions">
        <button type="button" class="cancel" ng-click="closeOrder()">
          បោះបង់
        </button>
        <button type="button" class="confirm" ng-click="openQR(Qr); $event.stopPropagationative()">
          បញ្ជាទិញ
        </button>
      </div>
    </form>
</div>
