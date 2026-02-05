<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Store current promo prices for the edit modal
    var currentPromoPrices = {};

    function setupAjaxPagination(paginationId, listId, searchId) {
        // Handle Pagination Clicks
        $(document).on('click', '#' + paginationId + ' a', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var search = $('#' + searchId).val();
            
            if(url === '#' || !url) return;

            if (url.indexOf('/promotions/fetch-menus') === -1) {
                 url = url.replace(/\/promotions\?/, '/promotions/fetch-menus?');
            }
             if (url.indexOf('/promotions/fetch-menus') === -1 && url.indexOf('/promotions') !== -1) {
                 url = url.replace('/promotions', '/promotions/fetch-menus');
            }

            if (search) {
                 if (url.indexOf('search=') === -1) {
                     var separator = url.indexOf('?') !== -1 ? '&' : '?';
                     url = url + separator + 'search=' + encodeURIComponent(search);
                 }
            }

            fetchMenus(url, listId, paginationId);
        });

        // Handle Search
        function doSearch() {
            var search = $('#' + searchId).val();
            var url = '/promotions/fetch-menus?search=' + encodeURIComponent(search);
            fetchMenus(url, listId, paginationId);
        }

        // Search Button
        $('#' + searchId).parent().next('button').on('click', function() {
             doSearch();
        });
        
        // Search Enter Key
        $('#' + searchId).on('keypress', function(e) {
            if(e.which == 13) {
                e.preventDefault(); 
                doSearch();
            }
        });
    }

    function fetchMenus(url, listId, paginationId) {
         $('#' + listId).css('opacity', '0.5');
         
         $.ajax({
            url: url,
            type: "GET",
            dataType: "json",
            success: function(data) {
                $('#' + listId).html(data.list);
                $('#' + paginationId).html(data.pagination);
                $('#' + listId).css('opacity', '1');

                // If this is the detail modal, re-apply prices
                if (listId === 'detailPromoMenuList') {
                    applyPrices();
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                 $('#' + listId).css('opacity', '1');
            }
        });
    }

    function applyPrices() {
        if ($.isEmptyObject(currentPromoPrices)) return;

        $('#detailPromoMenuList input[data-menuid]').each(function() {
            var menuid = $(this).data('menuid');
            var val = currentPromoPrices[menuid] || currentPromoPrices[Number(menuid)];
            if (val !== undefined) {
                $(this).val(val);
            }
        });
    }

    setupAjaxPagination('addMenuPagination', 'addPromoMenuList', 'addMenuSearch');
    setupAjaxPagination('detailPromoPagination', 'detailPromoMenuList', 'detailMenuSearch');

    // Override openDetailPromotion to fetch menus and store prices
    var originalOpenDetailPromotion = window.openDetailPromotion;

    window.openDetailPromotion = function(promotionId, promotionName, promoPrices, startTime, endTime) {
        currentPromoPrices = promoPrices || {};
        
        // Populate Time Inputs
        const startTimeInput = document.getElementById('detailStartTime');
        const endTimeInput = document.getElementById('detailEndTime');
        if (startTimeInput) startTimeInput.value = startTime || '';
        if (endTimeInput) endTimeInput.value = endTime || '';
        
        if (typeof originalOpenDetailPromotion === 'function') {
            originalOpenDetailPromotion(promotionId, promotionName, promoPrices, startTime, endTime);
        } else {
             // Fallback minimal implementation if original is missing/overwritten
             const modal = new bootstrap.Modal(document.getElementById('DetailPromotion'));
             modal.show();
             document.getElementById('detailPromotionName').value = promotionName;
             
            // Set form action logic from original... (simplified)
            const form = document.getElementById('detailPromotionForm');
            form.action = `/savepromotion/${promotionName}`;
            // We skip re-implementing the submit handler here, assuming original works or this fallback is rarely hit.
            // Ideally originalOpenDetailPromotion is available.
        }

        // Trigger fetch menus for the modal
        fetchMenus('/promotions/fetch-menus', 'detailPromoMenuList', 'detailPromoPagination');
    };
});
</script>
