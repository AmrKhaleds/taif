@extends('front.layouts.app')

@section('content')
    <header>
        <span class="heroOverlay">
            <img src="{{ asset('front/images/product1.png') }}" alt="hero banner">
        </span>

    </header>



    <section id="orderDetails">
        <form data-aos="fade-up" id="personalDetails" class="container" method="POST" action="{{ route('front.checkout.process') }}">
            @csrf
            <img src="{{ asset('front/images/navLogo.png') }}" alt="logo">

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <figure class="formInputs">
                <div class="inputHolder">
                    <label for="fullName">الأسم الكامل :</label>
                    <input required type="text" autocomplete="name" name="fullName" id="fullName"
                        placeholder="الأسم الكامل" value="{{ old('fullName') }}">
                    @error('fullName')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="inputHolder">
                    <label for="phone">رقم الهاتف :</label>
                    <input required type="tel" autocomplete="cc-number" name="phone" id="phone"
                        placeholder="رقم الهاتف " value="{{ old('phone') }}">
                    @error('phone')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="inputHolder">
                    <label for="email">البريد الالكتروني :</label>
                    <input required type="email" autocomplete="email" name="email" id="email"
                        placeholder="البريد الالكتروني " value="{{ old('email') }}">
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="inputHolder">
                    <label for="paymentMethod" class="arrow">
                        <img src="{{ asset('front/images/arrow.svg') }}" alt="arrow">
                    </label>
                    <label for="paymentMethod">طريقة الدفع :</label>
                    <select id="paymentMethod" name="paymentMethod" required>
                        <option value="" disabled selected>اختر طريقة الدفع</option>
                        <option value="click" {{ old('paymentMethod') == 'click' ? 'selected' : '' }}> الدفع كليك</option>
                        <option value="cash" {{ old('paymentMethod') == 'cash' ? 'selected' : '' }}>عند الاستلام</option>
                    </select>
                    @error('paymentMethod')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>


                <article class="innerSelects">

                    <div class="inputHolder smaller">
                        <label for="country">الدولة :</label>

                        <label for="country" class="arrow">
                            <img src="{{ asset('front/images/arrow.svg') }}" alt="arrow">
                        </label>
                        <select id="country" name="country" required>
                            <option value="" disabled selected>اختر الدولة</option>
                            @foreach($countryPricings as $country)
                                <option value="{{ $country->country_code }}"
                                    data-price="{{ $country->price }}"
                                    {{ old('country') == $country->country_code ? 'selected' : '' }}>
                                    {{ $country->country_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('country')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="inputHolder  smaller">
                        <label for="state">المحافظة :</label>
                        <input type="text" name="state" id="state" placeholder="المحافظة" value="{{ old('state') }}">
                        @error('state')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="inputHolder smaller">
                        <label for="address">العنوان :</label>
                        <input required type="text" autocomplete="street-address" name="address" id="address"
                            placeholder="العنوان  " value="{{ old('address') }}">
                        @error('address')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </article>

            </figure>


            <div class="priceAndComplete">
                <h4 class="productPrice">
                    <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_699_327)">
                            <path
                                d="M25.9909 4.98716C25.9909 8.93725 24.2689 11.807 24.1965 11.9267C24.0506 12.1651 23.7981 12.2959 23.5376 12.2959C23.4008 12.2959 23.263 12.2597 23.1383 12.1842C22.7741 11.9629 22.6575 11.4892 22.8777 11.125C22.8938 11.0989 24.4479 8.48661 24.4479 4.98716C24.4479 2.99149 23.1503 1.54302 21.3619 1.54302C19.6599 1.54302 18.2758 2.92711 18.2758 4.63007C18.2758 5.35531 18.6269 7.19808 18.7617 7.84687C18.8492 8.26431 18.5806 8.6727 18.1632 8.76021C17.7457 8.84571 17.3374 8.57915 17.2508 8.16272C17.1975 7.90823 16.7308 5.64601 16.7308 4.63007C16.7308 2.07714 18.8079 0 21.3619 0C24.0003 0 25.9909 2.14353 25.9909 4.98716ZM21.4926 6.20125C21.7994 8.76524 22.244 13.7615 21.7331 14.2704L10.5215 25.483C9.83248 26.173 8.71293 26.173 8.0229 25.482L0.52607 17.9861C-0.163964 17.2971 -0.163964 16.1776 0.52607 15.4875L11.7386 4.276C11.9167 4.09796 13.856 4.08991 16.0367 4.20357C16.0247 4.34742 15.9935 4.48321 15.9935 4.63007C15.9935 5.18934 16.1172 6.05641 16.247 6.81886C16.0186 7.15785 15.8849 7.56523 15.8849 8.0048C15.8849 9.17564 16.8344 10.1252 18.0053 10.1252C19.1761 10.1252 20.1257 9.17564 20.1257 8.0048C20.1257 7.28358 19.7645 6.64786 19.2143 6.26563C19.1017 5.59471 19.0111 4.94692 19.0111 4.63007C19.0111 4.56167 19.0252 4.4983 19.0313 4.4309C19.2998 4.45907 19.5644 4.48824 19.8148 4.51942C21.2965 4.70149 21.3116 4.69847 21.4926 6.20125ZM15.5167 14.5923C15.3427 14.1085 15.053 13.5281 14.4243 12.8602L15.2753 12.0082L14.3278 11.0617L13.4094 11.981C12.1802 11.1391 10.9128 11.2075 10.0528 12.0675C9.11528 13.005 9.33658 14.195 10.0246 15.5781C10.4974 16.5357 10.5839 17.0869 10.2167 17.454C9.83952 17.8312 9.23096 17.6673 8.67873 17.1161C8.05106 16.4884 7.68291 15.7129 7.49984 15.0842L6.07752 15.9271C6.24249 16.4964 6.68709 17.3082 7.31476 17.9761L6.38734 18.9045L7.33387 19.8521L8.3307 18.8562C9.64538 19.7837 10.9711 19.6589 11.8312 18.7989C12.7113 17.9167 12.7888 16.931 12.0343 15.3648C11.5113 14.2423 11.3856 13.691 11.6954 13.3822C11.967 13.1106 12.4498 13.0332 13.0785 13.6619C13.7755 14.3589 14.0069 15.0359 14.1326 15.394L15.5167 14.5923Z"
                                fill="#C31B1B" />
                        </g>
                        <defs>
                            <clipPath id="clip0_699_327">
                                <rect width="26" height="26" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>

                    السعر: <span id="productPrice"> 9.99 <span id="productCurrency">دينار</span></span>
                </h4>
                <button class="contact" type="submit">
                    اتمام الطلب
                    <svg width="26" height="25" viewBox="0 0 26 25" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M19.3139 18.3438C17.6762 18.3422 16.3472 19.6687 16.3456 21.3066C16.344 22.9446 17.6704 24.2736 19.3081 24.2753C20.9459 24.2768 22.2748 22.9503 22.2764 21.3124C22.2764 21.3114 22.2764 21.3105 22.2764 21.3095C22.2749 19.6733 20.9498 18.3469 19.3139 18.3438Z"
                            fill="white" />
                        <path
                            d="M24.5733 4.15059C24.5023 4.13685 24.4302 4.12987 24.358 4.12976H6.30255L6.01659 2.21645C5.83842 0.945789 4.75167 0.000391007 3.46871 0H1.14384C0.512101 0 0 0.512163 0 1.14397C0 1.77578 0.512101 2.28795 1.14384 2.28795H3.47155C3.61699 2.28689 3.74009 2.39519 3.75751 2.53964L5.51901 14.6143C5.76051 16.1486 7.08011 17.2805 8.63312 17.2854H20.5319C22.0271 17.2874 23.3169 16.2364 23.6174 14.7716L25.479 5.49107C25.599 4.87077 25.1935 4.27063 24.5733 4.15059Z"
                            fill="white" />
                        <path
                            d="M12.0493 21.1797C11.9797 19.5898 10.6677 18.3382 9.07646 18.3438C7.44007 18.4099 6.16711 19.7903 6.23324 21.4269C6.29669 22.9972 7.57395 24.2453 9.14511 24.2724H9.2166C10.8528 24.2007 12.121 22.816 12.0493 21.1797Z"
                            fill="white" />
                    </svg>
                </button>
            </div>
        </form>
    </section>
@endsection
@section('js')

<script defer>
  const telInput = document.getElementById("phone");

  // Block non-numeric keypress
  telInput.addEventListener("keypress", (e) => {
    if (!/[0-9]/.test(e.key)) e.preventDefault();
  });

  // Clean pasted text or mobile input
  telInput.addEventListener("input", () => {
    telInput.value = telInput.value.replace(/\D/g, "");
  });

  // تحديث السعر عند تغيير الدولة
  const countrySelect = document.getElementById("country");
  const productPrice = document.getElementById("productPrice");
  const productCurrency = document.getElementById("productCurrency");

  countrySelect.addEventListener("change", function() {
    const selectedOption = this.options[this.selectedIndex];
    const price = selectedOption.getAttribute("data-price");

    if (price) {
      productPrice.innerHTML = price + ' <span id="productCurrency">دينار</span>';
    }
  });

  // تحديد السعر الأولي إذا كان هناك قيمة محددة مسبقاً
  if (countrySelect.value) {
    const selectedOption = countrySelect.options[countrySelect.selectedIndex];
    const price = selectedOption.getAttribute("data-price");

    if (price) {
      productPrice.innerHTML = price + ' <span id="productCurrency">دينار</span>';
    }
  }
</script>
<script src="{{ asset('front/js/orderDetials.js') }}" defer></script>

@endsection
