<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$board_skin_url.'/style.css">', 0);
?>

<section id="bo_w">

    <!-- 게시물 작성/수정 시작 { -->
	<form name="fwrite" id="fwrite" action="/bbs/top_ems01.php" onsubmit="return fwrite_submit(this);" method="post" enctype="multipart/form-data" autocomplete="off" style="width:100%">
		<input type="hidden" name="uid" value="17011116164000">
		<input type="hidden" name="bo_table" value="bo3">
        <input type="hidden" name="count_zip" id="count_zip" value="1"/>
		<input type="hidden" name="save_check1" value="0">
		<input type="hidden" name="save_check2" value="0">
    
    <div class="ems">
	    <table class="t2">
		<tr>
		    <th><input type="radio" name="ems_type" value="ems" checked></th>
			<td><strong><span class="red">EMS</span> 신청</strong> <li class="s_btn"><a href="#" onclick="window.open('http://ems.epost.go.kr/front.EmsApplyGetNationCd.postal?is_return=Y','new','left=250,top=50,width=620,height=720,scrollbars=1');return false;">신청가능국가 검색</a></li>
			<p>- EMS 신청 가능한 국가 / 물품 중량 30kg 이하일 때</p>
			</td>
		    <th><input type="radio" name="ems_type" value="pems"></th>
			<td><strong><span class="red">프리미엄 EMS</span> 신청</strong>
			<p>- EMS 신청 불가능한 국가 / 물품 중량 30kg 이상 ~ 70kg 이하일 때</p>
			</td>
		</tr>
		</table>
	</div>

	<div class="line"></div>	
	
	<div class="tbox2">
	    <h3><strong>01.</strong> 보내는 분 주소</h3>
	</div>
	<div class="tboxb">
	    <p>정확한 배송을 위해 영문으로 작성해 주세요.</p>
	</div>

		<div class="twrap">
			<table class="t1">
				<tr>
					<th class="req"><span class="star">*</span><label for="">이 름</label></th>
					<td><input type="text" name="from_name" value="" id="from_name" class="t-input" required size="30" maxlength="20" ></td>
				</tr>

				<tr>
					<th class="req"><span class="star">*</span><label for="">주 소</label></th>
					<td>
						<input type="text" name="from_zip" value="" id="postcode" class="t-input ad" size="10" maxlength="10" placeholder="우편번호" >
						<input type="button" onclick="execDaumPostcode()" value="우편번호 찾기" required class="s_btn2" style="margin:0 0 5px;"><br/>
						<input type="text" name="from_kaddr_detail" value="" id="from_kaddr_detail" class="t-input ad" size="20" maxlength="50" placeholder="상세주소" >
						<input type="text" name="from_kaddr_basic" value="" id="address" class="t-input ad" required size="70" maxlength="100" placeholder="한글주소" ><br/>
						<input type="text" name="from_eaddr_detail" value="" id="from_eaddr_detail" class="t-input ad" size="20" maxlength="50" placeholder="상세주소" >
						<input type="text" name="from_eaddr_basic" value="" id="addressEnglish" class="t-input ad" required size="70" maxlength="100" placeholder="영문주소" >
					</td>
				</tr>

				<tr>
					<th class="req"><span class="star">*</span><label for="">전화번호</label></th>
					<td><input type="number" name="from_tel0" value="82" id="from_tel0" class="ro t-input" size="6" maxlength="4" readonly>
						<input type="number" name="from_tel1" value="" id="from_tel1" class="t-input" required size="6" maxlength="4" > -
						<input type="number" name="from_tel2" value="" id="from_tel2" class="t-input" required size="6" maxlength="4" > -
						<input type="number" name="from_tel3" value="" id="from_tel3" class="t-input" required size="6" maxlength="4" >
					</td>
				</tr>
				<tr>
					<th><label for="wr_name">이메일</label></th>
					<td>
						<input name="from_email1" type="text" id="email1" class="t-input" size="15" > @
						<input name="from_email2" type="text" id="email2" class="t-input" size="20" >
						<select name="email_select" id="email_select" onChange="checkemailaddy();">
							<option value="" selected>선택하세요</option>
							<option value="naver.com">naver.com</option>
							<option value="daum.net">daum.net</option>
							<option value="nate.com">nate.com</option>
							<option value="hotmail.com">hotmail.com</option>
							<option value="yahoo.com">yahoo.com</option>
							<option value="empas.com">empas.com</option>
							<option value="korea.com">korea.com</option>
							<option value="dreamwiz.com">dreamwiz.com</option>
							<option value="gmail.com">gmail.com</option>
							<option value="1">직접입력</option>
						</select>
					</td>
				</tr>


			<tr>
				<th scope="row"><span class="star">*</span><label for="wr_email">이메일</label></th>
				<td>
					<input type="text" name="wr_email_1" id="email_01" title="이메일 앞자리주소" />
					@
					<input type="text" name="wr_email_2" id="email_02" title="이메일 뒷자리주소" /> 
					<div class="select-box">
						<select id="email_select" title="이메일 뒷자리 선택">
							<option value="1">직접입력</option>
							<option value="naver.com">naver.com</option>
							<option value="daum.net">daum.net</option>
							<option value="gmail.com">gmail.com</option>
							<option value="hotmail.com">hotmail.com</option>  
							<option value="naver.com">nate.com</option>
						</select>
					</div>
				</td>
			</tr>
			 <script> 
			 $('#email_select').change(function() { $("#email_select option:selected").each(function() 
			 { if($(this).val()== '1') { 
				 $("#email_02").val(''); 
				 $("#email_02").attr("readonly",false); 
			 } else {
				 $("#email_02").val($(this).text()); 
				 $("#email_02").attr("readonly",true); 
			 } }); }); 
			</script> 


				<tr>
					<td colspan="3">
						<ul class="tdbtn">
							<il><span id="responseData1"></span></il>
                                                            <li class="btn3"><a href="javascript:call_addr1('test')">주소록 불러오기</a></li>
                                <li class="btn2"><a href="javascript:add_addr1()">주소저장</a></li>
                            						</ul>
					</td>
				</tr>

			</table>
		</div>

	<div class="line"></div>

	<div class="tbox2">
	    <h3><strong>02.</strong> 받는 분 (해외) 주소</h3>
	</div>
	<div class="tboxb">
	    <p>정확한 배송을 위해 영문으로 작성해 주세요.</p>
	</div>

		<div class="twrap">
			<table class="t1">
				<tr>
					<th class="req"><span class="star">*</span><label for="">이 름</label></th>
					<td><input type="text" name="to_name" value="" id="to_name" class="t-input" required size="30" maxlength="20" ></td>
				</tr>

				<tr>
					<th class="req"><span class="star">*</span><label for="">전화번호</label></th>
					<td>
						<input type="number" name="to_tel0" value="" id="country_code" class="ro t-input" size="6" maxlength="4" readonly onclick="window.open('http://topems.co.kr/pop_01.php','new','left=400,top=150,width=420,height=500,scrollbars=1,location=no');return false;">
						<li class="s_btn2">
							<a href="#" onclick="window.open('http://topems.co.kr/pop_01.php','new','left=400,top=150,width=420,height=500,scrollbars=1,location=no');return false;">국가번호찾기</a>
						</li>

						<input type="number" name="to_tel1" value="" id="to_tel1" class="t-input" required size="6" maxlength="4" > -
						<input type="number" name="to_tel2" value="" id="to_tel2" class="t-input" required size="6" maxlength="4" > -
						<input type="number" name="to_tel3" value="" id="to_tel3" class="t-input" required size="6" maxlength="4" >
					</td>
				</tr>

				<tr>
					<th class="req"><span class="star">*</span><label for="">국가선택</label></th>
					<td>
                                    <span id="viewPEMS">

                                    <select name="to_country_pems" id="board3_7_0"
											style="height: 24px; color: rgb(101, 101, 101); font-family: rixgob; font-size: 11px;"
											onchange="change_addr_count(this.value,0)">
                                        <option value="">국가명선택</option>
                                        <option value="가나 / GHANA">가나 / GHANA</option>
                                        <option value="가봉 / GABON">가봉 / GABON</option>
                                        <option value="가이아나 / GUYANA">가이아나 / GUYANA</option>
                                        <option value="감비아 / GAMBIA">감비아 / GAMBIA</option>
                                        <option value="과테말라 / GUATEMALA">과테말라 / GUATEMALA</option>
                                        <option value="그레나다 / GRENADA">그레나다 / GRENADA</option>
                                        <option value="그루지아 / GEORGIA">그루지아 / GEORGIA</option>
                                        <option value="그리스 / GREECE">그리스 / GREECE</option>
                                        <option value="기니 / GUINEA">기니 / GUINEA</option>
                                        <option value="기니비소 / GUINEA-BISSAU">기니비소 / GUINEA-BISSAU</option>
                                        <option value="나미비아 / NAMIBIA">나미비아 / NAMIBIA</option>
                                        <option value="나이지리아 / NIGERIA">나이지리아 / NIGERIA</option>
                                        <option value="남아프리카공화국 / REPUBIC OF SOUTH AFRICAN">남아프리카공화국 / REPUBIC OF SOUTH AFRICAN</option>
                                        <option value="네덜란드(네덜란드령앤틸리스) / NETHERLANDS(ANTILLES)">네덜란드(네덜란드령앤틸리스) / NETHERLANDS(ANTILLES)</option>
                                        <option value="네덜란드(네델란드) / NETHERLANDS">네덜란드(네델란드) / NETHERLANDS</option>
                                        <option value="네덜란드(아루바섬) / NETHERLANDS(ARUBA)">네덜란드(아루바섬) / NETHERLANDS(ARUBA)</option>
                                        <option value="네팔 / NEPAL">네팔 / NEPAL</option>
                                        <option value="노르웨이 / NORWAY">노르웨이 / NORWAY</option>
                                        <option value="뉴질랜드 / NEW ZEALAND">뉴질랜드 / NEW ZEALAND</option>
                                        <option value="뉴질랜드(쿡제도) / NEW ZEALAND(COOK ISLANDS)">뉴질랜드(쿡제도) / NEW ZEALAND(COOK ISLANDS)</option>
                                        <option value="니제르 / NIGER">니제르 / NIGER</option>
                                        <option value="니카라과 / NICARAGUA">니카라과 / NICARAGUA</option>
                                        <option value="덴마크 / DENMARK">덴마크 / DENMARK</option>
                                        <option value="덴마크(그린란드) / DENMARK(GREENLAND)">덴마크(그린란드) / DENMARK(GREENLAND)</option>
                                        <option value="덴마크(페로즈제도) / DENMARK(FAROE ISLAND)">덴마크(페로즈제도) / DENMARK(FAROE ISLAND)</option>
                                        <option value="도미니카공화국 / DOMINICAN REPUBLIC">도미니카공화국 / DOMINICAN REPUBLIC</option>
                                        <option value="도미니카연방 / DOMINICA">도미니카연방 / DOMINICA</option>
                                        <option value="독일 / GERMANY">독일 / GERMANY</option>
                                        <option value="동티모르 / EAST TIMOR">동티모르 / EAST TIMOR</option>
                                        <option value="라오스 / LAO PEOPLES DEM REP">라오스 / LAO PEOPLES DEM REP</option>
                                        <option value="라이베리아 / LIBERIA">라이베리아 / LIBERIA</option>
                                        <option value="라트비아 / LATVIA">라트비아 / LATVIA</option>
                                        <option value="러시아 / RUSSIAN FEDERATION">러시아 / RUSSIAN FEDERATION</option>
                                        <option value="레바논 / LEBANON">레바논 / LEBANON</option>
                                        <option value="레소토 / LESOTHO">레소토 / LESOTHO</option>
                                        <option value="루마니아 / ROMANIA">루마니아 / ROMANIA</option>
                                        <option value="룩셈부르크 / LUXEMBOURG">룩셈부르크 / LUXEMBOURG</option>
                                        <option value="르완다 / RWANDA">르완다 / RWANDA</option>
                                        <option value="리비아 / LIBYAN JAMAHIRIYA">리비아 / LIBYAN JAMAHIRIYA</option>
                                        <option value="리첸쉬테인 / LIECHTENSTEIN">리첸쉬테인 / LIECHTENSTEIN</option>
                                        <option value="리투아니아 / LITHUANIA">리투아니아 / LITHUANIA</option>
                                        <option value="마다가스카르 / MADAGASCAR">마다가스카르 / MADAGASCAR</option>
                                        <option value="마요트 / MAY0TTE">마요트 / MAY0TTE</option>
                                        <option value="마케도니아 / MACEDONIA">마케도니아 / MACEDONIA</option>
                                        <option value="말라위 / MALAWI">말라위 / MALAWI</option>
                                        <option value="말레이지아 / MALAYSIA">말레이지아 / MALAYSIA</option>
                                        <option value="말리 / MALI">말리 / MALI</option>
                                        <option value="멕시코 / MEXICO">멕시코 / MEXICO</option>
                                        <option value="모나코 / MONACO">모나코 / MONACO</option>
                                        <option value="모로코 / MOROCCO">모로코 / MOROCCO</option>
                                        <option value="모리셔스 / MAURITIUS">모리셔스 / MAURITIUS</option>
                                        <option value="모리타니 / MAURITANIA">모리타니 / MAURITANIA</option>
                                        <option value="모잠비크 / MOZAMBIQUE">모잠비크 / MOZAMBIQUE</option>
                                        <option value="몬테네그로 / Republic of Montenegro">몬테네그로 / Republic of Montenegro</option>
                                        <option value="몰도바 / MOLDOVA">몰도바 / MOLDOVA</option>
                                        <option value="몰디브 / MALDIVES">몰디브 / MALDIVES</option>
                                        <option value="몰타 / MALTA">몰타 / MALTA</option>
                                        <option value="몽골 / MONGOLIA">몽골 / MONGOLIA</option>
                                        <option value="미구(사모아, 구 서사모아) / U.S.A(WESTERN SAMOA)">미구(사모아, 구 서사모아) / U.S.A(WESTERN SAMOA)</option>
                                        <option value="미국 / U.S.A">미국 / U.S.A</option>
                                        <option value="미국(괌) / U.S.A(GUAM)">미국(괌) / U.S.A(GUAM)</option>
                                        <option value="미국(마아샬제도) / U.S.A(MARSHALL)">미국(마아샬제도) / U.S.A(MARSHALL)</option>
                                        <option value="미국(버진제도) / U.S.A(VIRGIN)">미국(버진제도) / U.S.A(VIRGIN)</option>
                                        <option value="미국(사모아제도) / U.S.A(SAMOA)">미국(사모아제도) / U.S.A(SAMOA)</option>
                                        <option value="미국(사이판) / U.S.A(MARIANA ISLANDS)">미국(사이판) / U.S.A(MARIANA ISLANDS)</option>
                                        <option value="미국(팔라우섬) / U.S.A(PALAU ISLANDS)">미국(팔라우섬) / U.S.A(PALAU ISLANDS)</option>
                                        <option value="미국(푸에르토리코섬) / U.S.A(PUERTO RICO)">미국(푸에르토리코섬) / U.S.A(PUERTO RICO)</option>
                                        <option value="미크로네시아(마이크로네시아) / MICRONESIA">미크로네시아(마이크로네시아) / MICRONESIA</option>
                                        <option value="바누아투 / VANUATU">바누아투 / VANUATU</option>
                                        <option value="바레인 / BAHRAIN">바레인 / BAHRAIN</option>
                                        <option value="바베이도스 / BARBADOS">바베이도스 / BARBADOS</option>
                                        <option value="바하마 / BAHAMAS">바하마 / BAHAMAS</option>
                                        <option value="방글라데시 / BANGLADESH">방글라데시 / BANGLADESH</option>
                                        <option value="베네수엘라 / VENEZUELA">베네수엘라 / VENEZUELA</option>
                                        <option value="베넹 / BENIN">베넹 / BENIN</option>
                                        <option value="베트남 / VIET NAM">베트남 / VIET NAM</option>
                                        <option value="벨기에 / BELGIUM">벨기에 / BELGIUM</option>
                                        <option value="벨라루스 / BELARUS">벨라루스 / BELARUS</option>
                                        <option value="벨리세 / BELIZE">벨리세 / BELIZE</option>
                                        <option value="보스니아헤르체코비나 / Bosnia and Herzegovina">보스니아헤르체코비나 / Bosnia and Herzegovina</option>
                                        <option value="보츠와나 / BOTSWANA">보츠와나 / BOTSWANA</option>
                                        <option value="볼리비아 / BOLIVIA">볼리비아 / BOLIVIA</option>
                                        <option value="부룬디 / BURUNDI">부룬디 / BURUNDI</option>
                                        <option value="부르키나파소 / BURKINA FASO">부르키나파소 / BURKINA FASO</option>
                                        <option value="부탄 / BHUTAN">부탄 / BHUTAN</option>
                                        <option value="불가리아 / BULGARIA(REP)">불가리아 / BULGARIA(REP)</option>
                                        <option value="브라질 / BRAZIL">브라질 / BRAZIL</option>
                                        <option value="브루네이(나이) / BRUNEI DARUSSALAM">브루네이(나이) / BRUNEI DARUSSALAM</option>
                                        <option value="사우디아라비아 / SAUDI ARABIA">사우디아라비아 / SAUDI ARABIA</option>
                                        <option value="사이프러스 / CYPRUS">사이프러스 / CYPRUS</option>
                                        <option value="산마리노 / SAN MARINO">산마리노 / SAN MARINO</option>
                                        <option value="세네갈 / SENEGAL">세네갈 / SENEGAL</option>
                                        <option value="세르비아/코소보 / Serbia/Kosovo">세르비아/코소보 / Serbia/Kosovo</option>
                                        <option value="세이쉘 / SEYCHELLES">세이쉘 / SEYCHELLES</option>
                                        <option value="세인트루시아 / SAINT LUCIA">세인트루시아 / SAINT LUCIA</option>
                                        <option value="세인트빈센트그레나딘 / SAINT VINCENT AND THE GRENADIN">세인트빈센트그레나딘 / SAINT VINCENT AND THE GRENADIN</option>
                                        <option value="세인트키츠네비스 / SAINT KITTS AND NEVIS">세인트키츠네비스 / SAINT KITTS AND NEVIS</option>
                                        <option value="솔로몬아일란드 / SOLOMON ISLANDS">솔로몬아일란드 / SOLOMON ISLANDS</option>
                                        <option value="수리남 / SURINAME">수리남 / SURINAME</option>
                                        <option value="스리랑카 / SRI LANKA">스리랑카 / SRI LANKA</option>
                                        <option value="스와질란드 / SWAZILAND">스와질란드 / SWAZILAND</option>
                                        <option value="스웨덴 / SWEDEN">스웨덴 / SWEDEN</option>
                                        <option value="스위스 / SWITZERLAND">스위스 / SWITZERLAND</option>
                                        <option value="스페인(에스파니아) / SPAIN">스페인(에스파니아) / SPAIN</option>
                                        <option value="슬로바키아 / SLOVAKIA">슬로바키아 / SLOVAKIA</option>
                                        <option value="슬로베니아 / SLOVENIA">슬로베니아 / SLOVENIA</option>
                                        <option value="시에라리온 / SIERRA LEONE">시에라리온 / SIERRA LEONE</option>
                                        <option value="싱가포르 / SINGAPORE">싱가포르 / SINGAPORE</option>
                                        <option value="아랍에미리트연합국 / UNITED ARAB EMIRATES">아랍에미리트연합국 / UNITED ARAB EMIRATES</option>
                                        <option value="아르메니아 / ARMENIA">아르메니아 / ARMENIA</option>
                                        <option value="아르헨티나 / ARGENTINA">아르헨티나 / ARGENTINA</option>
                                        <option value="아이슬란드 / ICELAND">아이슬란드 / ICELAND</option>
                                        <option value="아이티 / HAITI">아이티 / HAITI</option>
                                        <option value="아일란드(에이레) / IRELAND">아일란드(에이레) / IRELAND</option>
                                        <option value="아제르바이잔 / AZERBAIJAN">아제르바이잔 / AZERBAIJAN</option>
                                        <option value="아프가니스탄 / AFGHANISTAN">아프가니스탄 / AFGHANISTAN</option>
                                        <option value="안도라 / ANDORRA">안도라 / ANDORRA</option>
                                        <option value="알바니아 / ALBANIA">알바니아 / ALBANIA</option>
                                        <option value="알제리 / ALGERIA">알제리 / ALGERIA</option>
                                        <option value="앙골라 / ANGOLA">앙골라 / ANGOLA</option>
                                        <option value="앤티과바부다 / ANTIGUA AND BARBUDA">앤티과바부다 / ANTIGUA AND BARBUDA</option>
                                        <option value="에리트리아 / ERITREA">에리트리아 / ERITREA</option>
                                        <option value="에스토니아 / ESTONIA">에스토니아 / ESTONIA</option>
                                        <option value="에콰도르 / ECUADOR">에콰도르 / ECUADOR</option>
                                        <option value="에티오피아 / ETHIOPIA">에티오피아 / ETHIOPIA</option>
                                        <option value="엘살바도르 / EL SALVADOR">엘살바도르 / EL SALVADOR</option>
                                        <option value="영국 / UNITED KINGDOM">영국 / UNITED KINGDOM</option>
                                        <option value="영국(몽세라) / UNITED KINGDOM(MONTSERRAT)">영국(몽세라) / UNITED KINGDOM(MONTSERRAT)</option>
                                        <option value="영국(버뮤다섬) / UNITED KINGDOM(BERMUDA)">영국(버뮤다섬) / UNITED KINGDOM(BERMUDA)</option>
                                        <option value="영국(버진제도) / UNITED KINGDOM(VIRGIN)">영국(버진제도) / UNITED KINGDOM(VIRGIN)</option>
                                        <option value="영국(안귈라섬) / UNITED KINGDOM(ANGUILIA)">영국(안귈라섬) / UNITED KINGDOM(ANGUILIA)</option>
                                        <option value="영국(지브롤터) / UNITED KINGDOM(GIBRALTAR)">영국(지브롤터) / UNITED KINGDOM(GIBRALTAR)</option>
                                        <option value="영국(케이만제도) / UNITED KINGDOM(CAYMAN)">영국(케이만제도) / UNITED KINGDOM(CAYMAN)</option>
                                        <option value="영국(터크스케이코스제도) / UNITED KINGDOM(TURKS)">영국(터크스케이코스제도) / UNITED KINGDOM(TURKS)</option>
                                        <option value="예멘 / YEMEN">예멘 / YEMEN</option>
                                        <option value="오만 / OMAN">오만 / OMAN</option>
                                        <option value="오스트레일리아(노퍽섬) / AUSTRALIA(NORFOLK)">오스트레일리아(노퍽섬) / AUSTRALIA(NORFOLK)</option>
                                        <option value="오스트레일리아(호주) / AUSTRALIA">오스트레일리아(호주) / AUSTRALIA</option>
                                        <option value="오스트리아 / AUSTRIA">오스트리아 / AUSTRIA</option>
                                        <option value="온두라스 / HONDURAS(REP)">온두라스 / HONDURAS(REP)</option>
                                        <option value="요르단 / JORDAN">요르단 / JORDAN</option>
                                        <option value="우간다 / UGANDA">우간다 / UGANDA</option>
                                        <option value="우루과이 / URUGUAY">우루과이 / URUGUAY</option>
                                        <option value="우즈베크 / UZBEKISTAN">우즈베크 / UZBEKISTAN</option>
                                        <option value="우크라이나 / UKRAINE">우크라이나 / UKRAINE</option>
                                        <option value="이라크 / IRAQ">이라크 / IRAQ</option>
                                        <option value="이스라엘 / ISRAEL">이스라엘 / ISRAEL</option>
                                        <option value="이집트 / EGYPT">이집트 / EGYPT</option>
                                        <option value="이탈리아(이태리) / ITALY">이탈리아(이태리) / ITALY</option>
                                        <option value="인도 / INDIA">인도 / INDIA</option>
                                        <option value="인도네시아 / INDONESIA">인도네시아 / INDONESIA</option>
                                        <option value="일본 / JAPAN">일본 / JAPAN</option>
                                        <option value="자메이카 / JAMAICA">자메이카 / JAMAICA</option>
                                        <option value="잠바브웨 / ZIMBABWE">잠바브웨 / ZIMBABWE</option>
                                        <option value="잠비아 / ZAMBIA">잠비아 / ZAMBIA</option>
                                        <option value="중국 / CHINA(PEOPLES REP)">중국 / CHINA(PEOPLES REP)</option>
                                        <option value="중국(마카오) / MACAO">중국(마카오) / MACAO</option>
                                        <option value="중국(홍콩) / CHINA(HONG KONG)">중국(홍콩) / CHINA(HONG KONG)</option>
                                        <option value="중앙아프리카 / CENTRAL AFRICAN REP">중앙아프리카 / CENTRAL AFRICAN REP</option>
                                        <option value="지부티 / DJIBOUTI">지부티 / DJIBOUTI</option>
                                        <option value="차드 / CHAD">차드 / CHAD</option>
                                        <option value="체코 / CZECH REP">체코 / CZECH REP</option>
                                        <option value="칠레 / CHILE">칠레 / CHILE</option>
                                        <option value="카나리군도 / CANARY ISLANDS">카나리군도 / CANARY ISLANDS</option>
                                        <option value="카메룬 / CAMEROON">카메룬 / CAMEROON</option>
                                        <option value="카보베르데 / CAPE VERDE">카보베르데 / CAPE VERDE</option>
                                        <option value="카자흐스탄 / KAZAKHSTAN">카자흐스탄 / KAZAKHSTAN</option>
                                        <option value="카타르 / QATAR">카타르 / QATAR</option>
                                        <option value="캄보디아 / CAMBODIA">캄보디아 / CAMBODIA</option>
                                        <option value="캐나다 / CANADA">캐나다 / CANADA</option>
                                        <option value="케냐 / KENYA">케냐 / KENYA</option>
                                        <option value="코스타리카 / COSTA RICA">코스타리카 / COSTA RICA</option>
                                        <option value="코트디봐르 / COTE DLVOIRE(REP)">코트디봐르 / COTE DLVOIRE(REP)</option>
                                        <option value="콜롬비아 / COLOMBIA">콜롬비아 / COLOMBIA</option>
                                        <option value="콩고 / CONGO">콩고 / CONGO</option>
                                        <option value="쿠웨이트 / KUWAIT">쿠웨이트 / KUWAIT</option>
                                        <option value="크로아티아 / CROATIA">크로아티아 / CROATIA</option>
                                        <option value="키르키즈스탄 / KYRGYZSTAN">키르키즈스탄 / KYRGYZSTAN</option>
                                        <option value="키리바티 / KIRIBATI">키리바티 / KIRIBATI</option>
                                        <option value="타이(태국) / THAILAND">타이(태국) / THAILAND</option>
                                        <option value="타이완(대만) / TAIWAN">타이완(대만) / TAIWAN</option>
                                        <option value="타지키스탄 / TAJIKISTAN">타지키스탄 / TAJIKISTAN</option>
                                        <option value="탄자니아 / TANZANIA(UNITED REP)">탄자니아 / TANZANIA(UNITED REP)</option>
                                        <option value="터키 / TURKEY">터키 / TURKEY</option>
                                        <option value="토고 / TOGO">토고 / TOGO</option>
                                        <option value="통가 / TONGA(NIUAFOOU)">통가 / TONGA(NIUAFOOU)</option>
                                        <option value="투발루 / TUVALU">투발루 / TUVALU</option>
                                        <option value="튀니지 / TUNISIA">튀니지 / TUNISIA</option>
                                        <option value="트리니다드토바고 / TRINIDAD AND TOBAGO">트리니다드토바고 / TRINIDAD AND TOBAGO</option>
                                        <option value="파나마 / PANAMA(REP)">파나마 / PANAMA(REP)</option>
                                        <option value="파라과이 / PARAGUAY">파라과이 / PARAGUAY</option>
                                        <option value="파키스탄 / PAKISTAN">파키스탄 / PAKISTAN</option>
                                        <option value="파푸아뉴기니 / PAPUA NEW GUINEA">파푸아뉴기니 / PAPUA NEW GUINEA</option>
                                        <option value="페루 / PERU">페루 / PERU</option>
                                        <option value="포르투갈 / PORTUGAL">포르투갈 / PORTUGAL</option>
                                        <option value="폴란드 / POLAND(REP)">폴란드 / POLAND(REP)</option>
                                        <option value="프랑스 / FRANCE">프랑스 / FRANCE</option>
                                        <option value="프랑스(과데루프섬) / FRANCE(GUADELOUPE)">프랑스(과데루프섬) / FRANCE(GUADELOUPE)</option>
                                        <option value="프랑스(기아나) / FRANCE(GUIANA)">프랑스(기아나) / FRANCE(GUIANA)</option>
                                        <option value="프랑스(뉴칼레도니아섬) / FRANCE(NEW CALEDONIA)">프랑스(뉴칼레도니아섬) / FRANCE(NEW CALEDONIA)</option>
                                        <option value="프랑스(레위니옹섬) / FRANCE(REUNION)">프랑스(레위니옹섬) / FRANCE(REUNION)</option>
                                        <option value="프랑스(마르티니크섬) / FRANCE(MARTINIQUE)">프랑스(마르티니크섬) / FRANCE(MARTINIQUE)</option>
                                        <option value="프랑스(왈리스푸투나제도) / FRANCE(WALLIS AND FUTUNA)">프랑스(왈리스푸투나제도) / FRANCE(WALLIS AND FUTUNA)</option>
                                        <option value="프랑스(폴리네시아) / FRANCE(FRENCH POLYNESIA)">프랑스(폴리네시아) / FRANCE(FRENCH POLYNESIA)</option>
                                        <option value="피지 / FIJI">피지 / FIJI</option>
                                        <option value="핀란드 / FINLAND">핀란드 / FINLAND</option>
                                        <option value="필리핀 / PHILIPPINES">필리핀 / PHILIPPINES</option>
                                        <option value="헝가리 / HUNGARY(REP)">헝가리 / HUNGARY(REP)</option>
                                    </select>
                                </span>
						<span id="pricePEMS"><a href="javascript:open_price(0)">[요금표보기]</a></span>

						<span id="viewEMS">

                                    <select name="to_country_ems" id="board3_6_0"
											class="sel_nation"
											onchange="change_addr_count(this.value,0)" >
                                        <option value="">국가명선택</option>
                                        <option value="그리스 / GREECE">그리스 / GREECE</option>
                                        <option value="나이지리아 / NIGERIA">나이지리아 / NIGERIA</option>
                                        <option value="네덜란드(네덜란드령앤틸리스) / NETHERLANDS(ANTILLES)">네덜란드(네덜란드령앤틸리스) / NETHERLANDS(ANTILLES)</option>
                                        <option value="네덜란드(네델란드) / NETHERLANDS">네덜란드(네델란드) / NETHERLANDS</option>
                                        <option value="네팔 / NEPAL">네팔 / NEPAL</option>
                                        <option value="노르웨이 / NORWAY">노르웨이 / NORWAY</option>
                                        <option value="뉴질랜드 / NEW ZEALAND">뉴질랜드 / NEW ZEALAND</option>
                                        <option value="덴마크 / DENMARK">덴마크 / DENMARK</option>
                                        <option value="도미니카공화국 / DOMINICAN REPUBLIC">도미니카공화국 / DOMINICAN REPUBLIC</option>
                                        <option value="독일 / GERMANY">독일 / GERMANY</option>
                                        <option value="라오스 / LAO PEOPLES DEM REP">라오스 / LAO PEOPLES DEM REP</option>
                                        <option value="라트비아 / LATVIA">라트비아 / LATVIA</option>
                                        <option value="러시아 / RUSSIAN FEDERATION">러시아 / RUSSIAN FEDERATION</option>
                                        <option value="레소토 / LESOTHO">레소토 / LESOTHO</option>
                                        <option value="루마니아 / ROMANIA">루마니아 / ROMANIA</option>
                                        <option value="룩셈부르크 / LUXEMBOURG">룩셈부르크 / LUXEMBOURG</option>
                                        <option value="르완다 / RWANDA">르완다 / RWANDA</option>
                                        <option value="마케도니아 / MACEDONIA">마케도니아 / MACEDONIA</option>
                                        <option value="말레이지아 / MALAYSIA">말레이지아 / MALAYSIA</option>
                                        <option value="멕시코 / MEXICO">멕시코 / MEXICO</option>
                                        <option value="모로코 / MOROCCO">모로코 / MOROCCO</option>
                                        <option value="모리셔스 / MAURITIUS">모리셔스 / MAURITIUS</option>
                                        <option value="모잠비크 / MOZAMBIQUE">모잠비크 / MOZAMBIQUE</option>
                                        <option value="몰디브 / MALDIVES">몰디브 / MALDIVES</option>
                                        <option value="몽골 / MONGOLIA">몽골 / MONGOLIA</option>
                                        <option value="미국 / U.S.A">미국 / U.S.A</option>
                                        <option value="미얀마 / MYANMAR">미얀마 / MYANMAR</option>
                                        <option value="바레인 / BAHRAIN">바레인 / BAHRAIN</option>
                                        <option value="방글라데시 / BANGLADESH">방글라데시 / BANGLADESH</option>
                                        <option value="베트남 / VIET NAM">베트남 / VIET NAM</option>
                                        <option value="벨기에 / BELGIUM">벨기에 / BELGIUM</option>
                                        <option value="벨라루스 / BELARUS">벨라루스 / BELARUS</option>
                                        <option value="보스니아헤르체코비나 / Bosnia and Herzegovina">보스니아헤르체코비나 / Bosnia and Herzegovina</option>
                                        <option value="보츠와나 / BOTSWANA">보츠와나 / BOTSWANA</option>
                                        <option value="부탄 / BHUTAN">부탄 / BHUTAN</option>
                                        <option value="불가리아 / BULGARIA(REP)">불가리아 / BULGARIA(REP)</option>
                                        <option value="브라질 / BRAZIL">브라질 / BRAZIL</option>
                                        <option value="브루네이(나이) / BRUNEI DARUSSALAM">브루네이(나이) / BRUNEI DARUSSALAM</option>
                                        <option value="사우디아라비아 / SAUDI ARABIA">사우디아라비아 / SAUDI ARABIA</option>
                                        <option value="사이프러스 / CYPRUS">사이프러스 / CYPRUS</option>
                                        <option value="스리랑카 / SRI LANKA">스리랑카 / SRI LANKA</option>
                                        <option value="스웨덴 / SWEDEN">스웨덴 / SWEDEN</option>
                                        <option value="스위스 / SWITZERLAND">스위스 / SWITZERLAND</option>
                                        <option value="스페인(에스파니아) / SPAIN">스페인(에스파니아) / SPAIN</option>
                                        <option value="슬로바키아 / SLOVAKIA">슬로바키아 / SLOVAKIA</option>
                                        <option value="슬로베니아 / SLOVENIA">슬로베니아 / SLOVENIA</option>
                                        <option value="싱가포르 / SINGAPORE">싱가포르 / SINGAPORE</option>
                                        <option value="아랍에미리트연합국 / UNITED ARAB EMIRATES">아랍에미리트연합국 / UNITED ARAB EMIRATES</option>
                                        <option value="아르메니아 / ARMENIA">아르메니아 / ARMENIA</option>
                                        <option value="아르헨티나 / ARGENTINA">아르헨티나 / ARGENTINA</option>
                                        <option value="아일란드(에이레) / IRELAND">아일란드(에이레) / IRELAND</option>
                                        <option value="아제르바이잔 / AZERBAIJAN">아제르바이잔 / AZERBAIJAN</option>
                                        <option value="알바니아 / ALBANIA">알바니아 / ALBANIA</option>
                                        <option value="알제리 / ALGERIA">알제리 / ALGERIA</option>
                                        <option value="에리트리아 / ERITREA">에리트리아 / ERITREA</option>
                                        <option value="에스토니아 / ESTONIA">에스토니아 / ESTONIA</option>
                                        <option value="에콰도르 / ECUADOR">에콰도르 / ECUADOR</option>
                                        <option value="에티오피아 / ETHIOPIA">에티오피아 / ETHIOPIA</option>
                                        <option value="영국 / UNITED KINGDOM">영국 / UNITED KINGDOM</option>
                                        <option value="오만 / OMAN">오만 / OMAN</option>
                                        <option value="오스트레일리아(호주) / AUSTRALIA">오스트레일리아(호주) / AUSTRALIA</option>
                                        <option value="오스트리아 / AUSTRIA">오스트리아 / AUSTRIA</option>
                                        <option value="요르단 / JORDAN">요르단 / JORDAN</option>
                                        <option value="우즈베크 / UZBEKISTAN">우즈베크 / UZBEKISTAN</option>
                                        <option value="우크라이나 / UKRAINE">우크라이나 / UKRAINE</option>
                                        <option value="이란 / IRAN(ISLAMIC REP)">이란 / IRAN(ISLAMIC REP)</option>
                                        <option value="이스라엘 / ISRAEL">이스라엘 / ISRAEL</option>
                                        <option value="이집트 / EGYPT">이집트 / EGYPT</option>
                                        <option value="인도 / INDIA">인도 / INDIA</option>
                                        <option value="인도네시아 / INDONESIA">인도네시아 / INDONESIA</option>
                                        <option value="일본 / JAPAN">일본 / JAPAN</option>
                                        <option value="잠비아 / ZAMBIA">잠비아 / ZAMBIA</option>
                                        <option value="중국 / CHINA(PEOPLES REP)">중국 / CHINA(PEOPLES REP)</option>
                                        <option value="중국(마카오) / MACAO">중국(마카오) / MACAO</option>
                                        <option value="중국(홍콩) / CHINA(HONG KONG)">중국(홍콩) / CHINA(HONG KONG)</option>
                                        <option value="지부티 / DJIBOUTI">지부티 / DJIBOUTI</option>
                                        <option value="체코 / CZECH REP">체코 / CZECH REP</option>
                                        <option value="칠레 / CHILE">칠레 / CHILE</option>
                                        <option value="카보베르데 / CAPE VERDE">카보베르데 / CAPE VERDE</option>
                                        <option value="카자흐스탄 / KAZAKHSTAN">카자흐스탄 / KAZAKHSTAN</option>
                                        <option value="카타르 / QATAR">카타르 / QATAR</option>
                                        <option value="캄보디아 / CAMBODIA">캄보디아 / CAMBODIA</option>
                                        <option value="캐나다 / CANADA">캐나다 / CANADA</option>
                                        <option value="케냐 / KENYA">케냐 / KENYA</option>
                                        <option value="코스타리카 / COSTA RICA">코스타리카 / COSTA RICA</option>
                                        <option value="쿠바 / CUBA">쿠바 / CUBA</option>
                                        <option value="크로아티아 / CROATIA">크로아티아 / CROATIA</option>
                                        <option value="타이(태국) / THAILAND">타이(태국) / THAILAND</option>
                                        <option value="타이완(대만) / TAIWAN">타이완(대만) / TAIWAN</option>
                                        <option value="탄자니아 / TANZANIA(UNITED REP)">탄자니아 / TANZANIA(UNITED REP)</option>
                                        <option value="터키 / TURKEY">터키 / TURKEY</option>
                                        <option value="튀니지 / TUNISIA">튀니지 / TUNISIA</option>
                                        <option value="파나마 / PANAMA(REP)">파나마 / PANAMA(REP)</option>
                                        <option value="파키스탄 / PAKISTAN">파키스탄 / PAKISTAN</option>
                                        <option value="페루 / PERU">페루 / PERU</option>
                                        <option value="포르투갈 / PORTUGAL">포르투갈 / PORTUGAL</option>
                                        <option value="폴란드 / POLAND(REP)">폴란드 / POLAND(REP)</option>
                                        <option value="프랑스 / FRANCE">프랑스 / FRANCE</option>
                                        <option value="피지 / FIJI">피지 / FIJI</option>
                                        <option value="핀란드 / FINLAND">핀란드 / FINLAND</option>
                                        <option value="필리핀 / PHILIPPINES">필리핀 / PHILIPPINES</option>
                                        <option value="헝가리 / HUNGARY(REP)">헝가리 / HUNGARY(REP)</option>
                                    </select>
                                </span>
						<span id="priceEMS"><a href="javascript:open_price(0)">[요금표보기]</a></span>

					</td>
				</tr>

				<tr>
					<th><label for="">우편번호</label></th>
					<td><input type="text" name="to_zip" value="" id="to_zip" class="t-input"  size="30" maxlength="20" >
					</td>
				</tr>

				<tr>
					<th class="req"><span class="star">*</span><label for="">주 소</label></th>
					<td><input type="text" name="to_addr1" value="" id="to_addr1" class="t-input" required size="25" maxlength="100" placeholder="상세주소" >
						<input type="text" name="to_addr2" value="" id="to_addr2" class="t-input" required size="19" maxlength="100" placeholder="시/군 주소" >
						<input type="text" name="to_addr3" value="" id="to_addr3" class="t-input" required size="19" maxlength="100" placeholder="주/도 주소" >
						<input type="text" name="to_addr4" value="" id="country_name" value="" class="t-input" required size="19" maxlength="100" placeholder="국가명" readonly>
					</td>
				</tr>

				<tr>
					<th><label for="">배송메세지</label></th>
					<td><textarea name="to_msg" id="to_msg"></textarea></td>
				</tr>

				<tr>
					<td colspan="3">
						<ul class="tdbtn">
							<il><span id="responseData2"></span></il>
                                                            <li class="btn3"><a href="javascript:call_addr2('test')">주소록 불러오기</a></li>
                                <li class="btn2"><a href="javascript:add_addr2()">주소저장</a></li>
                            						</ul>
					</td>
				</tr>

			</table>
		</div>

	<div class="line"></div>

	<div class="tbox2">
	    <h3><strong>03.</strong> 내용물 정보표기</h3>
		<ul class="btn_wrap">
			<li class="btn1"><a href="#" onclick="window.open('http://ems.epost.go.kr/front.EmsApplyGoCondition.postal','new','left=250,top=50,width=630,height=720,scrollbars=1');return false;">국가별 중량/Box크기/금지품목 조회</a></li>
		</ul>
	</div>
	<div class="tboxb">
	    <p>정확한 배송을 위해 영문으로 작성해 주세요.</p>
	</div>

		<div class="twrap">
			<table class="t1">
				<tr>
				    <th class="req"><span class="star">*</span><label for="">물품명</label>
					    <span class="help">
						    <a href="#" onclick="window.open('http://topems.co.kr/pop_02.php','new','left=400,top=150,width=416,height=436,scrollbars=0,location=no');return false;"><img src="http://topems.co.kr/theme/nbiz04/img/help.png"></a>
						</span></th>
					<td>
					    <input type="text" name="goods_name" value="" id="goods_name" class="t-input" size="30" maxlength="20" required >
					</td>
                </tr>
				<tr>
					<th class="req"><span class="star">*</span><label for="">내용물 가격 (Value)</label></th>
					<td>
						<input type="number" name="goods_price_krw" value="0" id="krw" class="t-input" size="20" maxlength="20" required style="text-align:left" ><span class="basic">원</span> <span style="margin:0 10px;">>></span> <span class="basic">$</span>
						<input type="number" name="goods_price_usd" value="0" id="usd" class="t-usd" size="9" maxlength="20" readonly style="text-align:left"> <li class="s_btn2"><a href="javascript:change_money()">환율계산기</a></li>
						<p class="desc">* 환율기준 : 2017-01-11</p></td>
				</tr>

				

				<tr>
					<th class="req"><span class="star">*</span><label for="">발송구분</label></th>
					<td>
						<table border="0" cellpadding="0" cellspacing="0" style="font-size:11px;">
							<tr>
								<th><input type="radio" name="goods_kind" value="선물용(Gift)" checked ></th>
								<td>선물용(Gift)</td>
								<th><input type="radio" name="goods_kind" value="상품견본(Sample)" ></th>
								<td>상품견본(Sample)</td>
								<th><input type="radio" name="goods_kind" value="상업용(Merchandise)" ></th>
								<td>상업용(Merchandise)</td>
								<th><input type="radio" name="goods_kind" value="수출면장건(Merchandise)" ></th>
								<td>수출면장건(Merchandise)</td>
							</tr>
						</table>
						<p class="desc">* 수출 면장 일 경우 반드시 소포에 수출 면장을 동봉해서 보내주시기 바랍니다.</p></td>
				</tr>

				<tr>
					<th><label for="">수량 (Quantity)</label></th>
					<td><input type="text" name="goods_qtty" value="" id="goods_qtty" class="t-input" size="30" maxlength="20" >
						* Box 수량
					</td>
				</tr>

				<tr>
					<th><label for="">물품 원산지표시</label></th>
					<td><input type="text" name="goods_country" value="" id="goods_country" class="t-input" size="30" maxlength="20" >
						<p class="desc">* 예: KOREA, USA, CHINA </p></td>
				</tr>

				<tr>
					<th><label for="">보험 신청</label> <span class="help">
                                        <a href="#" onclick="window.open('http://topems.co.kr/pop_03.php','new','left=400,top=150,width=416,height=436,scrollbars=0,location=no');return false;"><img src="http://topems.co.kr/theme/nbiz04/img/help.png"></a></span></th>
					<td>
						<table border="0" cellpadding="0" cellspacing="0" style="font-size:11px;">
							<tr>
								<th><input type="radio" name="insure_request" value="yes" >
								</th>
								<td>예</td>
								<th><input type="radio" name="insure_request" value="no" checked >
								</th>
								<td>아니오</td>
							</tr>
						</table>
					</td>
				</tr>
				<script>
					function fmoney(s, n) {
						n = n > 0 && n <= 20 ? n : 2;
						s = parseFloat((s + "").replace(/[^\d\.-]/g, "")).toFixed(n) + "";
						var l = s.split(".")[0].split("").reverse(),
							r = s.split(".")[1];
						t = "";
						for (i = 0; i < l.length; i++) {
							t += l[i] + ((i + 1) % 3 == 0 && (i + 1) != l.length ? "," : "");
						}
						return t.split("").reverse().join("");
					}

					function change_money() {
						var s = document.fwrite.krw.value;
						var exchang_money = 0.0008383;
						//exchang_money = parseFloat((exchang_money + "").replace(/[^\d\.-]/g, "")).toFixed(2) + "";
						var usd_money = parseFloat(s * exchang_money).toFixed(2);


						document.getElementById('usd').value = usd_money;
					}

					function changefmoney(s, n) {
						if (s != "") {
							s = rmoney(s);
							n = n > 0 && n <= 20 ? n : 2;
							s = parseFloat((s + "").replace(/[^\d\.-]/g, "")).toFixed(n) + "";
							var l = s.split(".")[0].split("").reverse(),
								r = s.split(".")[1];
							t = "";
							for (i = 0; i < l.length; i++) {
								t += l[i] + ((i + 1) % 3 == 0 && (i + 1) != l.length ? "," : "");
							}
							document.all("krw").value = t.split("").reverse().join("");
						}
					}

					function rmoney(s) {
						return Number(parseFloat(s.replace(/[^\d\.-]/g, "")));
					}

					function check_insurance() {
						var price = document.all("krw").value;
						price = rmoney(price);
						var price1 = "114300";
						var price2 = "2500";
						var price3 = "550";
						var num = Math.floor(price / price1);
						var n_price = 0;
						if (num >= 1) {
							n_price = (num) * price3;
						}
						var insurance = Number(price2) + Number(n_price);
						document.all("board4_8").value = insurance;
					}
				</script>
				<tr>
					<th><label for="">예상 보험료</label></th>
					<td>
						<li class="s_btn2"><a href="javascript:check_insurance()">보험료 조회</a></li>
						<input type="text" name="insure_price" id="board4_8" class="t-input" size="14" maxlength="20" value="0" readonly><span class="basic">원</span>
						<p class="desc">* 내용물 가격 (Value) 입력 후 조회 버튼을 클릭해주세요.</p>
					</td>
				</tr>

				<tr>
					<td colspan="2" class="txt">
						<p><span class="point">※ 내용물 정보 표기는 해외 통관 시 중요 합니다.</span><br>
							자세한 내용은 상단에 기재된 [국가별 중량/Box크기/금지품목 조회]를 참고 하시고, 상담 필요시 고객센터로 연락주시거나 게시판에 질문사항 남겨주시면<br>
							담당자를 통해 답변 드리겠습니다.</p>
					</td>
				</tr>
			</table>
		</div>

	<div class="line"></div>

	<div class="tbox2" style="margin-bottom:10px !important">
	    <h3><strong>04.</strong> 픽업&포장신청 / 국내 택배요금</h3>
		<ul class="btn_wrap">
			<li class="btn1"><a href="">착불신청 시 요금안내</a></li>
		</ul>
	</div>

		<div class="twrap">
			<table class="t1">
				<tr>
					<th><label for="">픽업신청</label> <span class="help"><a href="#"
																		 onclick="window.open('http://topems.co.kr/pop_04.php','new','left=400,top=150,width=416,height=436,scrollbars=0,location=no');return false;"><img
									src="http://topems.co.kr/theme/nbiz04/img/help.png"></a></span></th>
					<td>
						<table border="0" cellpadding="0" cellspacing="0" style="font-size:11px;">
							<tr>
								<th style="width:60px !important">날짜 :</th>
								<td style="width:200px !important">
									<input type="text" name="pickup_date" value="" id="pickup_date" class="date-picker t-input" size="20" >
								</td>
								<th style="width:60px !important">시간대 :</th>
								<td style="width:200px !important">
									<select name="pickup_time" id="pickup_time" style="width:200px" >
										<option value="" selected>선택하세요</option>
										<option value="09:00 - 10:00">09:00 - 10:00</option>
										<option value="10:00 - 11:00">10:00 - 11:00</option>
										<option value="11:00 - 12:00">11:00 - 12:00</option>
										<option value="12:00 - 13:00">12:00 - 13:00</option>
										<option value="13:00 - 14:00">13:00 - 14:00</option>
										<option value="14:00 - 15:00">14:00 - 15:00</option>
										<option value="15:00 - 16:00">15:00 - 16:00</option>
										<option value="16:00 - 17:00">16:00 - 17:00</option>
										<option value="17:00 - 18:00">17:00 - 18:00</option>
										<option value="18:00 - 19:00">18:00 - 19:00</option>
									</select>
								</td>
							</tr>
						</table>
					</td>
				</tr>

				<tr>
					<th><label for="">포장신청</label>
						<span class="help"><a href="#" onclick="window.open('http://topems.co.kr/pop_05.php','new','left=400,top=150,width=416,height=436,scrollbars=0,location=no');return false;"><img src="http://topems.co.kr/theme/nbiz04/img/help.png"></a></span></th>
					<td>
						<table border="0" cellpadding="0" cellspacing="0" style="font-size:11px;">
							<tr>
								<th><input type="radio" name="pakage_request" value="yes" >
								</th>
								<td>예</td>
								<th><input type="radio" name="pakage_request" value="no" checked >
								</th>
								<td>아니오</td>
							</tr>
						</table>
					</td>
				</tr>

				<tr>
					<th><label for="">국내 택배요금</label></th>
					<td>
						<table border="0" cellpadding="0" cellspacing="0" style="font-size:11px;">
							<tr>
								<th><input type="radio" name="delivery_fee" value="선불" ></th>
								<td>선불</td>
								<th><input type="radio" name="delivery_fee" value="착불" checked ></th>
								<td>착불</td>
							</tr>
						</table>
						<p class="desc">* 원하시는 택배회사나 우체국 택배를 이용해 보내주시기 바랍니다.</p>
					</td>
				</tr>

				<tr>
					<td colspan="2" class="txt">
						<p>신청서 작성 후 TOP EMS로 물품을 보내주시면 정확한 금액(소포무게측정/보험료 및 국내 택배요금)을 알려드립니다.<br>
							배송비용 입금완료 즉시 국제특급 EMS 할인 서비스를 받으실 수 있습니다. </p>
					</td>
				</tr>
			</table>

		</div>

        <div class="submit_wrap">
                            <input type="submit" value="접수신청" id="btn_submit" accesskey="s" class="btn_submit">
                    </div>
	</form>


	<!-- iOS에서는 position:fixed 버그가 있음, 적용하는 사이트에 맞게 position:absolute 등을 이용하여 top,left값 조정 필요 -->
	<div id="layer"
		 style="display:none;position:fixed;overflow:hidden;z-index:1;-webkit-overflow-scrolling:touch;">
		<img src="//i1.daumcdn.net/localimg/localimages/07/postcode/320/close.png" id="btnCloseLayer"
			 style="cursor:pointer;position:absolute;right:-3px;top:-3px;z-index:1"
			 onclick="closeDaumPostcode()" alt="닫기 버튼">
	</div>

	<script src="http://dmaps.daum.net/map_js_init/postcode.v2.js"></script>
	<script>
		// 우편번호 찾기 화면을 넣을 element
		var element_layer = document.getElementById('layer');

		function closeDaumPostcode() {
			// iframe을 넣은 element를 안보이게 한다.
			element_layer.style.display = 'none';
		}

		function execDaumPostcode() {
			new daum.Postcode({
				oncomplete: function (data) {
					// 검색결과 항목을 클릭했을때 실행할 코드를 작성하는 부분.

					// 각 주소의 노출 규칙에 따라 주소를 조합한다.
					// 내려오는 변수가 값이 없는 경우엔 공백('')값을 가지므로, 이를 참고하여 분기 한다.
					var fullAddr = data.address; // 최종 주소 변수
					var extraAddr = ''; // 조합형 주소 변수

					// 기본 주소가 도로명 타입일때 조합한다.
					if (data.addressType === 'R') {
						//법정동명이 있을 경우 추가한다.
						if (data.bname !== '') {
							extraAddr += data.bname;
						}
						// 건물명이 있을 경우 추가한다.
						if (data.buildingName !== '') {
							extraAddr += (extraAddr !== '' ? ', ' + data.buildingName : data.buildingName);
						}
						// 조합형주소의 유무에 따라 양쪽에 괄호를 추가하여 최종 주소를 만든다.
						fullAddr += (extraAddr !== '' ? ' (' + extraAddr + ')' : '');
					}

					// 우편번호와 주소 정보를 해당 필드에 넣는다.
					document.getElementById('postcode').value = data.zonecode; //5자리 새우편번호 사용
					document.getElementById('address').value = fullAddr;
					document.getElementById('addressEnglish').value = data.addressEnglish;

					// iframe을 넣은 element를 안보이게 한다.
					// (autoClose:false 기능을 이용한다면, 아래 코드를 제거해야 화면에서 사라지지 않는다.)
					element_layer.style.display = 'none';
				},
				width: '100%',
				height: '100%'
			}).embed(element_layer);

			// iframe을 넣은 element를 보이게 한다.
			element_layer.style.display = 'block';

			// iframe을 넣은 element의 위치를 화면의 가운데로 이동시킨다.
			initLayerPosition();
		}

		// 브라우저의 크기 변경에 따라 레이어를 가운데로 이동시키고자 하실때에는
		// resize이벤트나, orientationchange이벤트를 이용하여 값이 변경될때마다 아래 함수를 실행 시켜 주시거나,
		// 직접 element_layer의 top,left값을 수정해 주시면 됩니다.
		function initLayerPosition() {
			var width = 550; //우편번호서비스가 들어갈 element의 width
			var height = 460; //우편번호서비스가 들어갈 element의 height
			var borderWidth = 5; //샘플에서 사용하는 border의 두께

			// 위에서 선언한 값들을 실제 element에 넣는다.
			element_layer.style.width = width + 'px';
			element_layer.style.height = height + 'px';
			element_layer.style.border = borderWidth + 'px solid';
			// 실행되는 순간의 화면 너비와 높이 값을 가져와서 중앙에 뜰 수 있도록 위치를 계산한다.
			element_layer.style.left = (((window.innerWidth || document.documentElement.clientWidth) - width) / 2 - borderWidth) + 'px';
			element_layer.style.top = (((window.innerHeight || document.documentElement.clientHeight) - height) / 2 - borderWidth) + 'px';
		}
	</script>


	<script>
				function html_auto_br(obj) {
			if (obj.checked) {
				result = confirm("자동 줄바꿈을 하시겠습니까?\n\n자동 줄바꿈은 게시물 내용중 줄바뀐 곳을<br>태그로 변환하는 기능입니다.");
				if (result)
					obj.value = "html2";
				else
					obj.value = "html1";
			}
			else
				obj.value = "";
		}

		function fwrite_submit(f) {
			var wr_content_editor = document.getElementById('wr_content');
if (!wr_content_editor.value) { alert("내용을 입력해 주십시오."); wr_content_editor.focus(); return false; }

			var subject = "";
			var content = "";
			$.ajax({
				url: g5_bbs_url + "/ajax.filter.php",
				type: "POST",
				data: {
					"subject": f.wr_subject.value,
					"content": f.wr_content.value
				},
				dataType: "json",
				async: false,
				cache: false,
				success: function (data, textStatus) {
					subject = data.subject;
					content = data.content;
				}
			});

			if (subject) {
				alert("제목에 금지단어('" + subject + "')가 포함되어있습니다");
				f.wr_subject.focus();
				return false;
			}

			if (content) {
				alert("내용에 금지단어('" + content + "')가 포함되어있습니다");
				if (typeof(ed_wr_content) != "undefined")
					ed_wr_content.returnFalse();
				else
					f.wr_content.focus();
				return false;
			}

			if (document.getElementById("char_count")) {
				if (char_min > 0 || char_max > 0) {
					var cnt = parseInt(check_byte("wr_content", "char_count"));
					if (char_min > 0 && char_min > cnt) {
						alert("내용은 " + char_min + "글자 이상 쓰셔야 합니다.");
						return false;
					}
					else if (char_max > 0 && char_max < cnt) {
						alert("내용은 " + char_max + "글자 이하로 쓰셔야 합니다.");
						return false;
					}
				}
			}

			
			document.getElementById("btn_submit").disabled = "disabled";

			return true;
		}
	</script>
</section>
		<!-- } 게시물 작성/수정 끝 -->

	</div>
</div>
</div>


<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
<script type="text/javascript" src="http://topems.co.kr/theme/nbiz04/js/calendar.js"></script>

<script>
	<!--

	function change_addr_count(country, num) {
		var new_country = country.split(" / ");
		//document.all("board3_11_"+num).value=new_country[1];
		document.fwrite.country_name.value = new_country[1];
	}

	//국가별 요금표 보기
	function open_price(num) {
		var ems_type = document.fwrite.ems_type;
		var emstype = "";
		for (i = 0; i < ems_type.length; i++) {
			if (ems_type[i].checked == true) {
				var emstype = ems_type[i].value;
			}
		}
		//alert(emstype);
		if(emstype == "ems") {
			var country = document.all("board3_6_" + num).value;
		} else {
			var country = document.all("board3_7_" + num).value;
		}

		if (country == "") {
			alert("국가를 선택해주세요.");
		} else {
			win_open("/bbs/price_select.php?ems_type=" + emstype + "&country=" + country + "&price_type=price2", "winZip1", "left=250,top=50,width=530,height=520,scrollbars=1");
		}
	}

	//주소 불러오기 1
	function call_addr1(mb_id) {
		win_open("./call_addr1.php?mb_id=" + mb_id, "CallAddr", "left=50,top=50,width=920,height=500,scrollbars=1");
	}

	function call_addr2(mb_id) {
		win_open("./call_addr2.php?mb_id=" + mb_id, "CallAddr", "left=50,top=50,width=920,height=500,scrollbars=1");
	}

	//주소 저장하기
	function add_addr1() {

		var f = document.fwrite;

		if (f.from_name.value == '') {
			alert("이름을 확인해주세요.");
			f.from_name.focus();
			return;
		}
		if (f.from_tel0.value == '' || f.from_tel1.value == '' || f.from_tel2.value == '' || f.from_tel3.value == '') {
			alert("전화번호를 확인해주세요.");
			return;
		}
		if (f.from_zip.value == '' || f.from_kaddr_basic.value == '' || f.from_eaddr_detail.value == '' || f.from_eaddr_basic.value == '') {
			alert("주소를 확인해주세요.");
			return;
		}

		if (f.save_check1.value == '1') {
			alert("이미 저장되었습니다.");
		} else {
			jQuery.ajax({
				type: "POST",
				data: {
					mb_id: "test",
					from_name: $("#from_name").val(),
					from_zip: $("#postcode").val(),
					from_kaddr_detail: $("#from_kaddr_detail").val(),
					from_kaddr_basic: $("#address").val(),
					from_eaddr_detail: $("#from_eaddr_detail").val(),
					from_eaddr_basic: $("#addressEnglish").val(),
					from_tel: $("#from_tel0").val() + '-' + $("#from_tel1").val() + '-' + $("#from_tel2").val() + '-' + $("#from_tel3").val(),
					from_email: $("#email1").val() + '-' + $("#email2").val(),
				},
				url: "/bbs/ajax.add_addr1.php",
				error: function () {
					alert("다시 실행해주시기 바랍니다.");
				},
				success: function (responseData, result) {
					$("#responseData1").html("저장되었습니다.");
					document.fwrite.save_check1.value = 1;

				}
			});
		}
	}

	function add_addr2() {

		var f = document.fwrite;

		if (f.to_name.value == '') {
			alert("이름을 확인해주세요.");
			f.to_name.focus();
			return;
		}
		if (f.to_addr1.value == '' || f.to_addr2.value == '' || f.to_addr3.value == '' || f.to_addr4.value == '') {
			alert("주소를 확인해주세요.");
			return;
		}
		if (f.to_tel0.value == '' || f.to_tel1.value == '' || f.to_tel2.value == '' || f.to_tel3.value == '') {
			alert("전화번호를 확인해주세요.");
			return;
		}


		if (f.save_check2.value == '1') {
			alert("이미 저장되었습니다.");
		} else {
			jQuery.ajax({
				type: "POST",
				data: {
					mb_id: "test",
					to_name: $("#to_name").val(),
					to_tel: $("#country_code").val() + '-' + $("#to_tel1").val() + '-' + $("#to_tel2").val() + '-' + $("#to_tel3").val(),
					to_zip: $("#to_zip").val(),
					to_addr1: $("#to_addr1").val(),
					to_addr2: $("#to_addr2").val(),
					to_addr3: $("#to_addr3").val(),
					to_addr4: $("#country_name").val(),
				},
				url: "/bbs/ajax.add_addr2.php",
				error: function () {
					alert("다시 실행해주시기 바랍니다.");
				},
				success: function (responseData, result) {
					$("#responseData2").html("저장되었습니다.");
					document.fwrite.save_check2.value = 1;
				}
			});
		}
	}

	//이메일 도메인
	function checkemailaddy() {
		if (document.fwrite.email_select.value == '1') {
			document.fwrite.from_email2.readOnly = false;
			document.fwrite.from_email2.value = '';
			document.fwrite.from_email2.focus();
		}
		else {
			document.fwrite.from_email2.readOnly = true;
			document.fwrite.from_email2.value = document.fwrite.email_select.value;
		}
	}
	//-->
</script>    </div>
</div>

<!-- } 콘텐츠 끝 -->
