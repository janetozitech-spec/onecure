"use strict";

var options = {
  series: [
    {
      name: "Investment",
      data: [44, 55, 57, 56, 61, 58, 63, 60, 66, 77, 55, 45],
    },
    {
      name: "Revenue",
      data: [76, 85, 101, 98, 87, 105, 91, 114, 94, 98, 70, 65],
    },
  ],
  chart: {
    type: "bar",
    height: 450,
    toolbar: {
      show: false,
    },
    foreColor: '#fff',
    options: {
        colors: ['white', '#ffab01']
    }
  },
  plotOptions: {
    bar: {
      horizontal: false,
      columnWidth: "55%",
      endingShape: "rounded",
    },
  },
  dataLabels: {
    enabled: false,
  },
  stroke: {
    show: true,
    width: 2,
    colors: ["transparent"],
  },
  xaxis: {
    categories: [
      "jan",
      "Feb",
      "Mar",
      "Apr",
      "May",
      "Jun",
      "Jul",
      "Aug",
      "Sep",
      "Oct",
      "Nov",
      "Dec",
    ],
  },
  fill: {
    opacity: 1,
    colors: ['#0148b9', '#ffab01']
  },
  tooltip: {
    y: {
      formatter: function (val) {
        return "$ " + val + " thousands";
      },
    },
    theme: "dark",
  },
  grid: {
    show: false,
  },
  legend: {
      markers: {
          fillColors: ['#0148b9', '#ffab01']
      }
  }
};
let balanceChart = document.querySelector("#chart");
if (balanceChart) {
  var chart = new ApexCharts(balanceChart, options);
  chart.render();
}
;
