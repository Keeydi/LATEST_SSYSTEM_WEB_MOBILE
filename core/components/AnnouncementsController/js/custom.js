
const module = `${URL_BASED}component/dashboard/`;
const component = `component/dashboard/`;

$(document).on('click', '.report_summary', function() {

    var ths = $(this);


    if(ths.data('type') == "page") {
        window.location.href = `${URL_BASED}component/transaction-bidding/index?val_status=` + ths.data('status');
    }


  


});


var chart = AmCharts.makeChart( "sales-analytics", {
    "type": "serial",
    "theme": "light",
    // "hideCredits": true,
    "marginRight": 40,
    "marginLeft": 40,
    "autoMarginOffset": 20,
    "dataDateFormat": "YYYY-MM-DD",
    "valueAxes": [ {
        "id": "v1",
        "axisAlpha": 0,
        "position": "left",
        "ignoreAxisWidth": true
    } ],
    "balloon": {
        "borderThickness": 1,
        "shadowAlpha": 0
    },
    "graphs": [ {
        "id": "g1",
        "balloon": {
            "drop": true,
            "adjustBorderColor": false,
            "color": "#ffffff",
            "type": "smoothedLine"
        },
        "fillAlphas": 0.5,
        "bullet": "round",
        "bulletBorderAlpha": 1,
        "bulletColor": "#FFFFFF",
        "lineColor": "#11c15b",
        "bulletSize": 5,
        "hideBulletsCount": 50,
        "lineThickness": 3,
        "title": "red line",
        "useLineColorForBulletBorder": true,
        "valueField": "value",
        "balloonText": "<span style='font-size:18px;'>[[value]]</span>"
    } ],
    "chartCursor": {
        "valueLineEnabled": true,
        "valueLineBalloonEnabled": true,
        "cursorAlpha": 0,
        "zoomable": false,
        "valueZoomable": true,
        "valueLineAlpha": 0.5
    },
    "chartScrollbar": {
        "autoGridCount": true,
        "graph": "g1",
        "oppositeAxis": true,
        "scrollbarHeight": 90
    },
    "categoryField": "date",
    "categoryAxis": {
        "parseDates": true,
        "dashLength": 1,
        "minorGridEnabled": true
    },
    "export": {
        "enabled": true
    },
    "dataProvider": [ {
        "date": "2024-07-27",
        "value": 153
    },{
        "date": "2024-12-27",
        "value": 5
    },{
        "date": "2024-11-27",
        "value": 3
    },{
        "date": "2024-10-27",
        "value": 2
    },{
        "date": "2024-08-27",
        "value": 1
    }]
} );

    $(document).ready(function () {
        $('#transactionTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            dom: 'Bfrtip', // Buttons above the table
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: 'Download Excel',
                    className: 'btn btn-success btn-sm'
                },
                {
                    extend: 'pdfHtml5',
                    text: 'Download PDF',
                    className: 'btn btn-danger btn-sm',
                    orientation: 'landscape', // Set PDF to landscape
                    pageSize: 'A4',
                    title: '',
                    customize: function (doc) {
                        // Add header to the PDF
                        doc.content.splice(0, 0, {
                            text: 'NIX-ASH OTO PWESTO DISPLAY CENTER\n' +
                                  '636 Aguinaldo Hwy, Imus, 4103 Cavite\n\n' +
                                  'TRANSACTION HISTORY REPORT\n' +
                                  'Filtered Date: December 1, 2024 – January 31, 2025\n\n',
                            style: 'header',
                            alignment: 'center',
                            margin: [0, 0, 0, 20],
                        });

                        // Define styles for the header and table
                        doc.styles.header = {
                            fontSize: 14,
                            bold: true,
                            color: '#333',
                        };

                        doc.styles.tableHeader = {
                            fontSize: 12,
                            bold: true,
                            fillColor: '#cccccc',
                            color: '#000',
                            alignment: 'center',
                        };
                    },
                    action: function (e, dt, button, config) {
                        // Generate the PDF
                        $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);

                    }
                }
            ]
        });
    });
