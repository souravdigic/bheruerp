days_wise();
month_wise();
$(document).ready(function(){
    var revenueChart = new FusionCharts({
      type: "column3d",
      renderAt: "chartContainer",
      width: "550",
      height: "350",
      dataFormat: "jsonurl",
      dataSource: "json/days_wise.json"
 
  });
	var revenueChart_month = new FusionCharts({
	  type: "Pie2D",
	  renderAt: "chartContainer",
	  width: "550",
	  height: "340",
	  dataFormat: "jsonurl",
	  dataSource: "json/month_wise.json"

	});
	revenueChart_month.render("chartContainer_month");
  revenueChart.render("chartContainer");
  
});
function days_wise(){
    $.getJSON(URL+"Index/data_display_days_wise",function(data){});         
}
function month_wise(){
    $.getJSON(URL+"Index/data_display_month_wise",function(data){});         
}