<!-- amCharts javascript code -->
<script type="text/javascript">
	AmCharts.makeChart("map",{
			"type": "map",
			"pathToImages": "http://www.amcharts.com/lib/3/images/",
			"addClassNames": true,
			"fontSize": 15,
			"color": "#FFFFFF",
			"projection": "mercator",
			"backgroundAlpha": 1,
			"backgroundColor": "rgba(80,80,80,1)",
			"dataProvider": {
				"map": "indonesiaLow",
				"getAreasFromMap": true,
				"images": [
					{
						"top": 40,
						"left": 60,
						"width": 80,
						"height": 40,
						"pixelMapperLogo": true,
						"imageURL": "http://pixelmap.amcharts.com/static/img/logo.svg",
						"url": "http://www.amcharts.com"
					}
				],
				"areas": [
					{
						"id": "ID-AC",
						"title": "Aceh",
						"color": "rgba(75,216,181,0.8)"
					},
					{
						"id": "ID-BA",
						"title": "Bali",
						"color": "rgba(245,230,15,0.8)"
					},
					{
						"id": "ID-BB",
						"title": "Bangka Belitung",
						"color": "rgba(245,230,15,0.8)"
					},
					{
						"id": "ID-BE",
						"title": "Bengkulu",
						"color": "rgba(243,54,27,0.8)"
					},
					{
						"id": "ID-BT",
						"title": "Banten",
						"color": "rgba(75,115,216,0.8)"
					},
					{
						"id": "ID-GO",
						"title": "Gorontalo",
						"color": "rgba(243,54,27,0.8)"
					},
					{
						"id": "ID-JA",
						"title": "Jambi",
						"color": "rgba(243,54,27,0.8)"
					},
					{
						"id": "ID-JB",
						"title": "Jawa Barat",
						"color": "rgba(216,207,75,0.8)"
					},
					{
						"id": "ID-JI",
						"title": "Jawa Timur",
						"color": "rgba(216,115,75,0.8)"
					},
					{
						"id": "ID-JT",
						"title": "Jawa Tengah",
						"color": "rgba(75,216,181,0.8)"
					},
					{
						"id": "ID-KB",
						"title": "Kalimantan Barat",
						"color": "rgba(75,115,216,0.8)"
					},
					{
						"id": "ID-KI",
						"title": "Kalimantan Timur",
						"color": "rgba(216,207,75,0.8)"
					},
					{
						"id": "ID-KS",
						"title": "Kalimantan Selatan",
						"color": "rgba(243,54,27,0.8)"
					},
					{
						"id": "ID-KT",
						"title": "Kalimantan Tengah",
						"color": "rgba(216,115,75,0.8)"
					},
					{
						"id": "ID-KU",
						"title": "Kalimantan Utara",
						"color": "rgba(75,216,181,0.8)"
					},
					{
						"id": "ID-LA",
						"title": "Lampung",
						"color": "rgba(243,54,27,0.8)"
					},
					{
						"id": "ID-MA",
						"title": "Maluku",
						"color": "rgba(243,54,27,0.8)"
					},
					{
						"id": "ID-MU",
						"title": "Maluku Utara",
						"color": "rgba(75,115,216,0.8)"
					},
					{
						"id": "ID-NB",
						"title": "Nusa Tenggara Barat",
						"color": "rgba(245,230,15,0.8)"
					},
					{
						"id": "ID-NT",
						"title": "Nusa Tenggara Timur",
						"color": "rgba(216,115,75,0.8)"
					},
					{
						"id": "ID-PA",
						"title": "Papua",
						"color": "rgba(75,216,181,0.8)"
					},
					{
						"id": "ID-PB",
						"title": "Papua Barat",
						"color": "rgba(216,207,75,0.8)"
					},
					{
						"id": "ID-RI",
						"title": "Riau",
						"color": "rgba(216,207,75,0.8)"
					},
					{
						"id": "ID-SA",
						"title": "Sulawesi Utara",
						"color": "rgba(216,115,75,0.8)"
					},
					{
						"id": "ID-SB",
						"title": "Sumatera Barat",
						"color": "rgba(75,115,216,0.8)"
					},
					{
						"id": "ID-SG",
						"title": "Sulawesi Tenggara",
						"color": "rgba(216,115,75,0.8)"
					},
					{
						"id": "ID-SN",
						"title": "Sulawesi Selatan",
						"color": "rgba(216,207,75,0.8)"
					},
					{
						"id": "ID-SR",
						"title": "Sulawesi Barat",
						"color": "rgba(243,54,27,0.8)"
					},
					{
						"id": "ID-SS",
						"title": "Sumatera Selatan",
						"color": "rgba(216,115,75,0.8)"
					},
					{
						"id": "ID-ST",
						"title": "Sulawesi Tengah",
						"color": "rgba(75,115,216,0.8)"
					},
					{
						"id": "ID-SU",
						"title": "Sumatera Utara",
						"color": "rgba(216,115,75,0.8)"
					},
					{
						"id": "ID-YO",
						"title": "Yogyakarta",
						"color": "rgba(245,230,15,0.8)"
					},
					{
						"id": "TL",
						"title": "Timor-Leste",
						"color": "rgba(216,207,75,0.8)"
					},
					{
						"id": "MY-13",
						"title": "Sarawak",
						"color": "rgba(243,54,27,0.8)"
					}
				]
			},
			"balloon": {
				"horizontalPadding": 15,
				"borderAlpha": 0,
				"borderThickness": 1,
				"verticalPadding": 15
			},
			"areasSettings": {
				"color": "rgba(129,129,129,1)",
				"outlineColor": "rgba(80,80,80,1)",
				"rollOverOutlineColor": "rgba(80,80,80,1)",
				"rollOverBrightness": 20,
				"selectedBrightness": 20,
				"selectable": true,
				"unlistedAreasAlpha": 0,
				"unlistedAreasOutlineAlpha": 0
			},
			"imagesSettings": {
				"alpha": 1,
				"color": "rgba(129,129,129,1)",
				"outlineAlpha": 0,
				"rollOverOutlineAlpha": 0,
				"outlineColor": "rgba(80,80,80,1)",
				"rollOverBrightness": 20,
				"selectedBrightness": 20,
				"selectable": true
			},
			"linesSettings": {
				"color": "rgba(129,129,129,1)",
				"selectable": true,
				"rollOverBrightness": 20,
				"selectedBrightness": 20
			},
			"zoomControl": {
				"zoomControlEnabled": true,
				"homeButtonEnabled": false,
				"panControlEnabled": false,
				"right": 38,
				"bottom": 30,
				"minZoomLevel": 0.25,
				"gridHeight": 100,
				"gridAlpha": 0.1,
				"gridBackgroundAlpha": 0,
				"gridColor": "#FFFFFF",
				"draggerAlpha": 1,
				"buttonCornerRadius": 2
			}
		});
</script>

<div id="map" style="width: 100%; height: 657px;"></div>

