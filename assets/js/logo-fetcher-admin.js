/**
 * Logo Fetcher Admin JavaScript
 */
(function($) {
    'use strict';

    $(document).ready(function() {
        // Pagination state - MUST be defined before any function calls
        let currentPage = 1;
        let totalPages = 1;
        let currentSearch = '';

        // Load initial listings
        loadListingsWithoutLogos();

        // Refresh button
        $('#eh-refresh-listings').on('click', function() {
            loadListingsWithoutLogos();
        });

        // Search functionality
        let searchTimeout;
        $('#eh-listing-search').on('input', function() {
            clearTimeout(searchTimeout);
            const search = $(this).val();
            searchTimeout = setTimeout(function() {
                loadListingsWithoutLogos(search, 1); // Reset to page 1 on search
            }, 300);
        });

        // Filter dropdowns
        $('#eh-filter-category, #eh-filter-featured, #eh-filter-logo').on('change', function() {
            loadListingsWithoutLogos(currentSearch, 1); // Reset to page 1 on filter change
        });

        // Select all checkbox
        $('#eh-select-all-listings').on('change', function() {
            const isChecked = $(this).is(':checked');
            $('.eh-listing-checkbox').prop('checked', isChecked);
            updateFetchSelectedButton();
            updateBulkSelectionCount();
        });

        // Individual checkbox change
        $(document).on('change', '.eh-listing-checkbox', function() {
            updateFetchSelectedButton();
            updateBulkSelectionCount();
            // Update "select all" checkbox state
            const total = $('.eh-listing-checkbox').length;
            const checked = $('.eh-listing-checkbox:checked').length;
            $('#eh-select-all-listings').prop('checked', total === checked && total > 0);
        });

        // Bulk Edit - Enable/disable fields
        $('.eh-bulk-enable').on('change', function() {
            const field = $(this).data('field');
            const isChecked = $(this).is(':checked');
            
            // Enable/disable the associated input
            $(`#bulk_${field}`).prop('disabled', !isChecked);
            
            updateBulkEditButton();
        });

        // Update bulk selection count display
        function updateBulkSelectionCount() {
            const count = $('.eh-listing-checkbox:checked').length;
            const $countDisplay = $('#eh-bulk-selection-count');
            $countDisplay.text(`${count} listing${count !== 1 ? 's' : ''} selected`);
            $countDisplay.toggleClass('has-selection', count > 0);
            updateBulkEditButton();
        }

        // Update bulk edit button state
        function updateBulkEditButton() {
            const hasSelection = $('.eh-listing-checkbox:checked').length > 0;
            const hasEnabledField = $('.eh-bulk-enable:checked').length > 0;
            $('#eh-apply-bulk-edit').prop('disabled', !(hasSelection && hasEnabledField));
        }

        // Apply bulk edit
        $('#eh-apply-bulk-edit').on('click', function() {
            const listingIds = [];
            $('.eh-listing-checkbox:checked').each(function() {
                listingIds.push($(this).val());
            });
            
            if (listingIds.length === 0) {
                showResult('Please select at least one listing.', 'error');
                return;
            }
            
            // Collect field data
            const bulkData = {};
            
            if ($('.eh-bulk-enable[data-field="country"]').is(':checked')) {
                bulkData.country = $('#bulk_country').val();
            }
            if ($('.eh-bulk-enable[data-field="featured"]').is(':checked')) {
                bulkData.featured = $('#bulk_featured').val();
            }
            if ($('.eh-bulk-enable[data-field="tags"]').is(':checked')) {
                bulkData.tags = $('#bulk_tags').val();
            }
            if ($('.eh-bulk-enable[data-field="rating"]').is(':checked')) {
                bulkData.rating = $('#bulk_rating').val();
            }
            if ($('.eh-bulk-enable[data-field="review_count"]').is(':checked')) {
                bulkData.review_count = $('#bulk_review_count').val();
            }
            
            if (Object.keys(bulkData).length === 0) {
                showResult('Please select at least one field to update.', 'error');
                return;
            }
            
            startBulkEdit(listingIds, bulkData);
        });

        // Bulk edit processing
        function startBulkEdit(listingIds, bulkData) {
            const $progressContainer = $('#eh-bulk-progress-container');
            const $progressFill = $('#eh-bulk-progress-fill');
            const $progressText = $('#eh-bulk-progress-text');
            const $progressDetails = $('#eh-bulk-progress-details');
            const $resultsContainer = $('#eh-bulk-results-container');
            const $resultsList = $('#eh-bulk-results-list');
            const $button = $('#eh-apply-bulk-edit');
            
            $button.prop('disabled', true).text('Processing...');
            $progressContainer.show();
            $resultsContainer.show();
            $resultsList.empty();
            
            let offset = 0;
            const batchSize = 5;
            const total = listingIds.length;
            let successCount = 0;
            let errorCount = 0;
            const startTime = Date.now();
            
            function processBatch() {
                const batch = listingIds.slice(offset, offset + batchSize);
                
                $.ajax({
                    url: ehLogoFetcher.ajaxUrl,
                    type: 'POST',
                    data: {
                        action: 'eh_bulk_edit_listings',
                        nonce: ehLogoFetcher.nonce,
                        listing_ids: batch,
                        bulk_data: bulkData
                    },
                    success: function(response) {
                        if (response.success) {
                            const processed = Math.min(offset + batchSize, total);
                            const percentage = Math.round((processed / total) * 100);
                            
                            $progressFill.css('width', percentage + '%');
                            $progressText.text(percentage + '%');
                            $progressDetails.text(`Processing... ${processed} of ${total} listings`);
                            
                            // Add results
                            response.data.results.forEach(function(result) {
                                const statusClass = result.success ? 'success' : 'error';
                                const statusIcon = result.success ? '✓' : '✗';
                                
                                if (result.success) {
                                    successCount++;
                                } else {
                                    errorCount++;
                                }
                                
                                const now = new Date();
                                const timeStr = now.toLocaleTimeString();
                                
                                const resultHtml = `
                                    <div class="eh-result-item ${statusClass}">
                                        <span class="eh-result-status">${statusIcon}</span>
                                        <div class="eh-result-content">
                                            <div class="eh-result-title">${escapeHtml(result.title)}</div>
                                            <div class="eh-result-message">${escapeHtml(result.message)}</div>
                                        </div>
                                        <span class="eh-result-time">${timeStr}</span>
                                    </div>
                                `;
                                $resultsList.prepend(resultHtml);
                            });
                            
                            // Continue if more
                            offset += batchSize;
                            if (offset < total) {
                                setTimeout(processBatch, 300);
                            } else {
                                const finalElapsed = Math.floor((Date.now() - startTime) / 1000);
                                const finalMinutes = Math.floor(finalElapsed / 60).toString().padStart(2, '0');
                                const finalSeconds = (finalElapsed % 60).toString().padStart(2, '0');
                                
                                $progressFill.css('width', '100%');
                                $progressText.text('100%');
                                $progressDetails.html(`<strong>Complete</strong> - Updated ${total} listings in ${finalMinutes}:${finalSeconds}`);
                                
                                $button.prop('disabled', false).text('Apply to Selected Listings');
                                
                                showResult(`Bulk edit complete! ${successCount} successful, ${errorCount} failed.`, successCount > 0 ? 'success' : 'error');
                                
                                // Clear checkboxes
                                $('.eh-listing-checkbox').prop('checked', false);
                                $('#eh-select-all-listings').prop('checked', false);
                                updateFetchSelectedButton();
                                updateBulkSelectionCount();
                            }
                        } else {
                            showResult(response.data.message || 'Error processing bulk edit.', 'error');
                            $button.prop('disabled', false).text('Apply to Selected Listings');
                        }
                    },
                    error: function() {
                        showResult('Error processing bulk edit. Please try again.', 'error');
                        $button.prop('disabled', false).text('Apply to Selected Listings');
                    }
                });
            }
            
            processBatch();
        }

        // Fetch all missing logos (dedicated button)
        $('#eh-fetch-all-missing-logos').on('click', function() {
            const $button = $(this);
            $button.prop('disabled', true).text('Loading missing listings...');
            
            $.ajax({
                url: ehLogoFetcher.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'eh_get_all_missing_logos',
                    nonce: ehLogoFetcher.nonce
                },
                success: function(response) {
                    if (response.success && response.data.listing_ids.length > 0) {
                        const count = response.data.count;
                        showResult(`Found ${count} listings without logos. Starting fetch...`, 'success');
                        startBulkLogoFetch(response.data.listing_ids);
                    } else {
                        showResult('No listings without logos found. All listings already have logos.', 'success');
                        $button.prop('disabled', false).text('Fetch All Missing Logos');
                    }
                },
                error: function() {
                    showResult('Error loading missing listings. Please try again.', 'error');
                    $button.prop('disabled', false).text('Fetch All Missing Logos');
                }
            });
        });

        // Start Bulk Logo Fetch with filters
        $('#eh-start-bulk-logo-fetch').on('click', function() {
            const filter = $('input[name="logo_fetch_filter"]:checked').val();
            let listingIds = [];
            
            if (filter === 'selected') {
                $('.eh-listing-checkbox:checked').each(function() {
                    listingIds.push($(this).val());
                });
                
                if (listingIds.length === 0) {
                    showResult('Please select at least one listing or choose a different filter.', 'error');
                    return;
                }
            } else if (filter === 'no_logo') {
                // Get all visible listings without logos
                $('.eh-listing-row').each(function() {
                    const $row = $(this);
                    const hasLogo = $row.find('.eh-status-badge').hasClass('fetched');
                    const hasUrl = $row.find('.eh-listing-url a').length > 0;
                    if (!hasLogo && hasUrl) {
                        listingIds.push($row.data('id'));
                    }
                });
                
                if (listingIds.length === 0) {
                    showResult('No listings without logos found on current page. Navigate through pages or use "All Listings" filter.', 'error');
                    return;
                }
            } else if (filter === 'all') {
                // Get all visible listings with URLs
                $('.eh-listing-row').each(function() {
                    const $row = $(this);
                    const hasUrl = $row.find('.eh-listing-url a').length > 0;
                    if (hasUrl) {
                        listingIds.push($row.data('id'));
                    }
                });
                
                if (listingIds.length === 0) {
                    showResult('No listings with URLs found on current page.', 'error');
                    return;
                }
            }
            
            startBulkLogoFetch(listingIds);
        });

        // Enhanced Bulk Logo Fetch with real-time updates
        function startBulkLogoFetch(listingIds) {
            const $progressContainer = $('#eh-progress-container');
            const $progressFill = $('#eh-progress-fill');
            const $progressPercentage = $('#eh-progress-percentage');
            const $progressDetails = $('#eh-progress-details');
            const $resultsContainer = $('#eh-results-container');
            const $resultsList = $('#eh-results-list');
            const $button = $('#eh-start-bulk-logo-fetch');
            
            // Reset and show progress
            $button.prop('disabled', true).text('Fetching...');
            $('#eh-fetch-all-logos, #eh-fetch-selected-listings').prop('disabled', true);
            
            $progressContainer.show();
            $resultsContainer.show();
            $resultsList.empty();
            
            // Reset stats
            $('#eh-stat-success').text('0');
            $('#eh-stat-failed').text('0');
            $('#eh-stat-processed').text('0 / ' + listingIds.length);
            $('#eh-stat-time').text('00:00');
            
            let offset = 0;
            const batchSize = 3; // Smaller batches for more frequent updates
            const total = listingIds.length;
            let successCount = 0;
            let errorCount = 0;
            const startTime = Date.now();
            let timerInterval;
            
            // Start timer
            timerInterval = setInterval(function() {
                const elapsed = Math.floor((Date.now() - startTime) / 1000);
                const minutes = Math.floor(elapsed / 60).toString().padStart(2, '0');
                const seconds = (elapsed % 60).toString().padStart(2, '0');
                $('#eh-stat-time').text(`${minutes}:${seconds}`);
            }, 1000);
            
            function processBatch() {
                const batch = listingIds.slice(offset, offset + batchSize);
                
                if (batch.length === 0) {
                    // All done
                    clearInterval(timerInterval);
                    
                    const finalElapsed = Math.floor((Date.now() - startTime) / 1000);
                    const finalMinutes = Math.floor(finalElapsed / 60).toString().padStart(2, '0');
                    const finalSeconds = (finalElapsed % 60).toString().padStart(2, '0');
                    
                    $progressFill.css('width', '100%');
                    $progressPercentage.text('100%');
                    $progressDetails.html(`<strong>Complete!</strong> Fetched ${successCount} logos, ${errorCount} failed in ${finalMinutes}:${finalSeconds}`);
                    $('#eh-stat-time').text(`${finalMinutes}:${finalSeconds}`);
                    
                    $button.prop('disabled', false).text('Start Bulk Logo Fetch');
                    $('#eh-fetch-selected-listings').prop('disabled', $('.eh-listing-checkbox:checked').length === 0);
                    
                    showResult(`Bulk logo fetch complete! ${successCount} successful, ${errorCount} failed.`, successCount > 0 ? 'success' : 'error');
                    
                    // Refresh the listings to show updated logo status
                    setTimeout(function() {
                        loadListingsWithoutLogos(currentSearch, currentPage);
                    }, 2000);
                    
                    return;
                }
                
                $.ajax({
                    url: ehLogoFetcher.ajaxUrl,
                    type: 'POST',
                    data: {
                        action: 'eh_fetch_logos_batch',
                        nonce: ehLogoFetcher.nonce,
                        listing_ids: listingIds,
                        offset: offset,
                        batch_size: batchSize
                    },
                    success: function(response) {
                        if (response.success) {
                            const processed = Math.min(offset + batchSize, total);
                            const percentage = Math.round((processed / total) * 100);
                            
                            // Update progress bar
                            $progressFill.css('width', percentage + '%');
                            $progressPercentage.text(percentage + '%');
                            $progressDetails.text(`Processing batch... ${processed} of ${total} listings`);
                            
                            // Update stats
                            $('#eh-stat-processed').text(`${processed} / ${total}`);
                            
                            // Process results
                            response.data.results.forEach(function(result) {
                                const statusClass = result.result.success ? 'success' : 'error';
                                const statusIcon = result.result.success ? '✓' : '✗';
                                
                                if (result.result.success) {
                                    successCount++;
                                } else {
                                    errorCount++;
                                }
                                
                                const now = new Date();
                                const timeStr = now.toLocaleTimeString();
                                const domain = result.result.domain ? ` (${result.result.domain})` : '';
                                
                                const resultHtml = `
                                    <div class="eh-result-item ${statusClass}">
                                        <span class="eh-result-status">${statusIcon}</span>
                                        <div class="eh-result-content">
                                            <div class="eh-result-title">${escapeHtml(result.title)}${domain}</div>
                                            <div class="eh-result-message">${escapeHtml(result.result.message)}</div>
                                        </div>
                                        <span class="eh-result-time">${timeStr}</span>
                                    </div>
                                `;
                                $resultsList.prepend(resultHtml);
                                
                                // Update row status in table if exists
                                const $row = $(`.eh-listing-row[data-id="${result.id}"]`);
                                if ($row.length) {
                                    if (result.result.success) {
                                        $row.find('.eh-status-badge').removeClass('pending error').addClass('fetched').text('Has Logo');
                                    } else {
                                        $row.find('.eh-status-badge').removeClass('pending fetched').addClass('error').text('Error');
                                    }
                                }
                            });
                            
                            // Update success/fail counts
                            $('#eh-stat-success').text(successCount);
                            $('#eh-stat-failed').text(errorCount);
                            
                            // Continue with next batch
                            offset += batchSize;
                            setTimeout(processBatch, 300);
                        } else {
                            clearInterval(timerInterval);
                            showResult('Error during bulk fetch: ' + (response.data.message || 'Unknown error'), 'error');
                            $button.prop('disabled', false).text('Start Bulk Logo Fetch');
                        }
                    },
                    error: function() {
                        clearInterval(timerInterval);
                        showResult('Network error during bulk fetch. Please try again.', 'error');
                        $button.prop('disabled', false).text('Start Bulk Logo Fetch');
                    }
                });
            }
            
            processBatch();
        }

        // Fetch single logo
        $(document).on('click', '.eh-fetch-single', function() {
            const $button = $(this);
            const listingId = $button.data('id');
            
            $button.prop('disabled', true).text(ehLogoFetcher.strings.fetching);
            
            $.ajax({
                url: ehLogoFetcher.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'eh_fetch_logo_single',
                    nonce: ehLogoFetcher.nonce,
                    listing_id: listingId
                },
                success: function(response) {
                    if (response.success) {
                        showResult(response.data.message, 'success');
                        // Remove row from table
                        $button.closest('tr').fadeOut(300, function() {
                            $(this).remove();
                            updateEmptyState();
                        });
                        updateStats();
                    } else {
                        showResult(response.data.message || ehLogoFetcher.strings.error, 'error');
                        $button.prop('disabled', false).text('Fetch');
                    }
                },
                error: function() {
                    showResult(ehLogoFetcher.strings.error, 'error');
                    $button.prop('disabled', false).text('Fetch');
                }
            });
        });

        // Fetch selected listings (secondary button)
        $('#eh-fetch-selected-listings').on('click', function() {
            const listingIds = [];
            
            $('.eh-listing-checkbox:checked').each(function() {
                listingIds.push($(this).val());
            });
            
            if (listingIds.length === 0) {
                showResult('No listings selected.', 'error');
                return;
            }
            
            startBulkLogoFetch(listingIds);
        });

        // Clear all logos
        $('#eh-clear-all-logos').on('click', function() {
            if (!confirm(ehLogoFetcher.strings.confirmClear)) {
                return;
            }
            
            const $button = $(this);
            $button.prop('disabled', true).text('Clearing...');
            
            $.ajax({
                url: ehLogoFetcher.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'eh_clear_fetched_logos',
                    nonce: ehLogoFetcher.nonce
                },
                success: function(response) {
                    if (response.success) {
                        showResult(response.data.message, 'success');
                        loadListingsWithoutLogos();
                        updateStats();
                    } else {
                        showResult(response.data.message || ehLogoFetcher.strings.error, 'error');
                    }
                    $button.prop('disabled', false).text('Clear All Fetched Logos');
                },
                error: function() {
                    showResult(ehLogoFetcher.strings.error, 'error');
                    $button.prop('disabled', false).text('Clear All Fetched Logos');
                }
            });
        });

        // Preview logo fetch
        $('#eh-preview-fetch').on('click', function() {
            const url = $('#eh-preview-url').val().trim();
            
            if (!url) {
                showPreviewError('Please enter a URL');
                return;
            }
            
            const $button = $(this);
            $button.prop('disabled', true).text('Fetching...');
            
            const source = $('#logo_source').val();
            const size = $('#image_size').val();
            const domain = extractDomain(url);
            
            // For scrape source, use AJAX
            if (source === 'scrape') {
                $.ajax({
                    url: ehLogoFetcher.ajaxUrl,
                    type: 'POST',
                    data: {
                        action: 'eh_preview_scrape_logo',
                        nonce: ehLogoFetcher.nonce,
                        website_url: url
                    },
                    success: function(response) {
                        if (response.success && response.data.logo_url) {
                            // Load the image to get dimensions
                            const img = new Image();
                            img.onload = function() {
                                showPreviewImage(response.data.logo_url, domain, img.width, img.height);
                                $button.prop('disabled', false).text('Preview Logo');
                            };
                            img.onerror = function() {
                                showPreviewImage(response.data.logo_url, domain, 'N/A', 'N/A');
                                $button.prop('disabled', false).text('Preview Logo');
                            };
                            img.src = response.data.logo_url;
                        } else {
                            showPreviewError(response.data.message || 'Could not scrape logo from website.');
                            $button.prop('disabled', false).text('Preview Logo');
                        }
                    },
                    error: function() {
                        showPreviewError('Error scraping logo. Please try again.');
                        $button.prop('disabled', false).text('Preview Logo');
                    }
                });
                return;
            }
            
            // Build logo URL based on settings for other sources
            let logoUrl = '';
            
            switch (source) {
                case 'google':
                    logoUrl = `https://www.google.com/s2/favicons?domain=${domain}&sz=${size}`;
                    break;
                case 'duckduckgo':
                    logoUrl = `https://icons.duckduckgo.com/ip3/${domain}.ico`;
                    break;
                case 'faviconkit':
                    logoUrl = `https://api.faviconkit.com/${domain}/${size}`;
                    break;
                case 'direct':
                    logoUrl = `https://${domain}/favicon.ico`;
                    break;
            }
            
            // Test if image loads
            const img = new Image();
            img.onload = function() {
                showPreviewImage(logoUrl, domain, img.width, img.height);
                $button.prop('disabled', false).text('Preview Logo');
            };
            img.onerror = function() {
                showPreviewError('Could not load logo from this URL. Try a different source.');
                $button.prop('disabled', false).text('Preview Logo');
            };
            img.src = logoUrl;
        });

        // Helper functions
        function loadListingsWithoutLogos(search = '', page = 1) {
            const $tbody = $('#eh-listings-tbody');
            $tbody.html('<tr><td colspan="5" class="eh-loading">Loading listings...</td></tr>');
            
            currentSearch = search;
            currentPage = page;
            
            // Get filter values
            const category = $('#eh-filter-category').val();
            const featured = $('#eh-filter-featured').val();
            const logoStatus = $('#eh-filter-logo').val();
            
            const ajaxData = {
                action: 'eh_get_listings_without_logos',
                nonce: ehLogoFetcher.nonce,
                search: search,
                page: page
            };
            
            // Add filters if set
            if (category) ajaxData.category = category;
            if (featured) ajaxData.featured = featured;
            if (logoStatus) ajaxData.logo_status = logoStatus;
            
            $.ajax({
                url: ehLogoFetcher.ajaxUrl,
                type: 'POST',
                data: ajaxData,
                success: function(response) {
                    if (response.success) {
                        if (response.data.listings.length > 0) {
                            renderListingsTable(response.data.listings);
                            renderPagination(response.data.total, response.data.pages, response.data.current_page);
                        } else {
                            $tbody.html('<tr><td colspan="5" class="eh-loading">No listings found.</td></tr>');
                            $('#eh-pagination').remove();
                        }
                    } else {
                        $tbody.html('<tr><td colspan="5" class="eh-loading">Error loading listings.</td></tr>');
                    }
                },
                error: function() {
                    $tbody.html('<tr><td colspan="5" class="eh-loading">Error loading listings.</td></tr>');
                }
            });
        }

        function renderListingsTable(listings) {
            const $tbody = $('#eh-listings-tbody');
            $tbody.empty();
            
            listings.forEach(function(listing) {
                const logoStatus = listing.has_logo 
                    ? '<span class="eh-status-badge fetched">Has Logo</span>' 
                    : '<span class="eh-status-badge pending">No Logo</span>';
                
                const urlDisplay = listing.url 
                    ? `<a href="${escapeHtml(listing.url)}" target="_blank" rel="noopener">${escapeHtml(listing.url.substring(0, 40))}${listing.url.length > 40 ? '...' : ''}</a>`
                    : '<span style="color: #8c8f94;">-</span>';
                
                const fetchButton = listing.url 
                    ? `<button type="button" class="button button-small eh-fetch-single" data-id="${listing.id}">Fetch Logo</button>`
                    : `<button type="button" class="button button-small" disabled title="No URL">No URL</button>`;
                
                const row = `
                    <tr class="eh-listing-row" data-id="${listing.id}">
                        <td class="check-column">
                            <input type="checkbox" class="eh-listing-checkbox" value="${listing.id}" />
                        </td>
                        <td>
                            <div class="eh-listing-title">${escapeHtml(listing.title)}</div>
                        </td>
                        <td>
                            <div class="eh-listing-url">${urlDisplay}</div>
                        </td>
                        <td>
                            ${logoStatus}
                        </td>
                        <td>
                            <div class="eh-listing-actions">
                                ${fetchButton}
                                <a href="${listing.edit_link}" class="button button-small" target="_blank">Edit</a>
                                <a href="${listing.view_link}" class="button button-small" target="_blank">View</a>
                            </div>
                        </td>
                    </tr>
                `;
                $tbody.append(row);
            });
        }

        function renderPagination(total, pages, currentPage) {
            $('#eh-pagination').remove();
            
            if (pages <= 1) return;
            
            let paginationHtml = '<div id="eh-pagination" class="eh-pagination">';
            paginationHtml += `<span class="eh-pagination-info">${total} listings total</span>`;
            paginationHtml += '<div class="eh-pagination-buttons">';
            
            // Previous button
            if (currentPage > 1) {
                paginationHtml += `<button type="button" class="button eh-page-btn" data-page="${currentPage - 1}">« Prev</button>`;
            }
            
            // Page numbers
            const startPage = Math.max(1, currentPage - 2);
            const endPage = Math.min(pages, currentPage + 2);
            
            for (let i = startPage; i <= endPage; i++) {
                if (i === currentPage) {
                    paginationHtml += `<button type="button" class="button button-primary eh-page-btn active" data-page="${i}">${i}</button>`;
                } else {
                    paginationHtml += `<button type="button" class="button eh-page-btn" data-page="${i}">${i}</button>`;
                }
            }
            
            // Next button
            if (currentPage < pages) {
                paginationHtml += `<button type="button" class="button eh-page-btn" data-page="${currentPage + 1}">Next »</button>`;
            }
            
            paginationHtml += '</div></div>';
            
            $('#eh-listings-table-container').after(paginationHtml);
        }

        // Pagination click handler
        $(document).on('click', '.eh-page-btn', function() {
            const page = $(this).data('page');
            loadListingsWithoutLogos(currentSearch, page);
        });

        function updateFetchSelectedButton() {
            const checkedCount = $('.eh-listing-checkbox:checked').length;
            const $button = $('#eh-fetch-selected-listings');
            
            if (checkedCount > 0) {
                $button.prop('disabled', false).text(`Fetch Selected (${checkedCount})`);
            } else {
                $button.prop('disabled', true).text('Fetch Selected Listings');
            }
        }

        function updateEmptyState() {
            const $tbody = $('#eh-listings-tbody');
            if ($tbody.find('tr').length === 0) {
                $tbody.html('<tr><td colspan="5" class="eh-loading">No more listings without logos.</td></tr>');
            }
        }

        function showResult(message, type) {
            // Remove any existing notices
            $('.eh-logo-fetcher-wrap .notice').remove();
            
            const noticeClass = type === 'success' ? 'notice-success' : 'notice-error';
            const notice = `
                <div class="notice ${noticeClass} is-dismissible">
                    <p>${escapeHtml(message)}</p>
                </div>
            `;
            
            $('.eh-logo-fetcher-wrap h1').after(notice);
            
            // Auto dismiss after 5 seconds
            setTimeout(function() {
                $('.eh-logo-fetcher-wrap .notice').fadeOut(300, function() {
                    $(this).remove();
                });
            }, 5000);
        }

        function showPreviewImage(url, domain, width, height) {
            const $result = $('#eh-preview-result');
            $result.html(`
                <div class="eh-preview-image-container">
                    <img src="${escapeHtml(url)}" alt="Logo preview" class="eh-preview-image" />
                    <div class="eh-preview-image-info">
                        <strong>${escapeHtml(domain)}</strong><br>
                        Size: ${width}x${height}px<br>
                        URL: <code>${escapeHtml(url)}</code>
                    </div>
                </div>
            `);
        }

        function showPreviewError(message) {
            const $result = $('#eh-preview-result');
            $result.html(`<div class="eh-preview-error">${escapeHtml(message)}</div>`);
        }

        function updateStats() {
            // Reload page to update stats after a short delay
            setTimeout(function() {
                location.reload();
            }, 2000);
        }

        function extractDomain(url) {
            url = url.replace(/^https?:\/\//, '');
            url = url.replace(/^www\./, '');
            const parts = url.split('/');
            return parts[0];
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    });
})(jQuery);
