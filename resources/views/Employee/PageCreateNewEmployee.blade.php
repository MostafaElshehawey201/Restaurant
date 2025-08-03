@include("Master.MasterHeader")


<!-- contact form -->
	<div class="contact-from-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="mb-5 col-lg-8 mb-lg-0">
					<div class="form-title">
						<h2>اضافة موظف جديد</h2>
					</div>
				 	<div id="form_status"></div>
					<div class="contact-form">
                        @if(session('success'))
                        <div class="text-success">
                            {{session('success')}}
                        </div>
                        @endif

                        @if(session()-> has('error'))    
                        <div class="text-red">
                            {{session('error')}}
                        </div>
                        @endif
						<form method="POST" action="CreateNewEmployee">
                            @csrf
							<p>
								<input type="text" value="{{old('name')}}" placeholder="الاسم" name="name" id="name">
                                @error("name")
                                    {{$message}}
                                @enderror
                                <input type="tel" value="{{old('phone')}}" placeholder="رقم الهاتف" name="phone" id="phone">
                                @error("phone")
                                    {{$message}}
                                @enderror
							</p>
							<p>
                                <input  type="email"  value="{{old('email')}}" placeholder="الحساب الالكتروني" name="email" id="email">
                                @error("email")
                                    {{$message}}
                                @enderror
							</p>
							<p>
								   <select class="form-control" name="job_title">
                                    <option disabled selected>اختر القسم</option>
									<option value="حسابات">حسابات</option>
									<option value="نظافة">نظافة</option>
									<option value="وجابات سريعة">وجابات سريعة</option>
									<option value="مكرونات">مكرونات</option>
									<option value="معجانات">معجانات</option>
									<option value="مشويات">مشويات</option>
									<option value="مشروبات ساخنة">مشروبات ساخنة</option>
									<option value="مشروبات سموزي">مشروبات سموزي</option>
									<option value="حلويات">حلويات</option>
                                </select>
							</p>
							<p><textarea name="description" id="description" cols="30" rows="10" placeholder="وصف عن الموظف">{{old('description')}}</textarea></p>
							<input type="hidden" name="token" value="FsWga4&@f6aw" />
							<p><input type="submit" value="انشاء موظف جديد"></p>
						</form>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="contact-form-wrap">
						<div class="contact-form-box">
							<h4><i class="fas fa-map"></i> Shop Address</h4>
							<p>34/8, East Hukupara <br> Gifirtok, Sadan. <br> Country Name</p>
						</div>
						<div class="contact-form-box">
							<h4><i class="far fa-clock"></i> Shop Hours</h4>
							<p>MON - FRIDAY: 8 to 9 PM <br> SAT - SUN: 10 to 8 PM </p>
						</div>
						<div class="contact-form-box">
							<h4><i class="fas fa-address-book"></i> Contact</h4>
							<p>Phone: +00 111 222 3333 <br> Email: support@fruitkha.com</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end contact form -->



@include("Master.MasterFooter")