/**
 * Enhanced Bulk Action functionality for admin listing pages
 * Fixed positioning design that doesn't push content down
 * Note: Styles are defined in bulk-action-bar.blade.php
 */

(function($) {
    'use strict';

    // Bulk Action handler class
    class BulkActionHandler {
        constructor() {
            this.selectedItems = [];
            this.init();
        }

        init() {
            this.bindEvents();
        }

        bindEvents() {
            // Override existing checkbox select all functionality
            $('.checkbox-select-all').off('click.bulkaction').on('click.bulkaction', (e) => {
                this.handleSelectAll(e);
            });

            // Individual checkbox handling
            $(document).off('change.bulkaction', 'tbody input[type="checkbox"][name="id[]"]')
                      .on('change.bulkaction', 'tbody input[type="checkbox"][name="id[]"]', (e) => {
                this.handleIndividualSelect(e);
            });

            // Global functions for bulk actions
            window.clearSelection = () => this.clearSelection();
            window.bulkAction = (action) => this.performBulkAction(action);

            // Close toolbar on ESC key
            $(document).on('keydown', (e) => {
                if (e.key === 'Escape' && this.selectedItems.length > 0) {
                    this.clearSelection();
                }
            });
        }

        handleSelectAll(e) {
            const isChecked = $(e.target).prop('checked');
            const checkboxes = $(e.target).parents('table').eq(0).find('tbody input[type="checkbox"]:not(:disabled)');
            
            checkboxes.each((index, checkbox) => {
                $(checkbox).prop('checked', isChecked);
                const row = $(checkbox).closest('tr');
                const id = $(checkbox).val();
                
                if (isChecked) {
                    row.addClass('selected');
                    if (this.selectedItems.indexOf(id) === -1) {
                        this.selectedItems.push(id);
                    }
                } else {
                    row.removeClass('selected');
                    this.selectedItems = this.selectedItems.filter(item => item !== id);
                }
            });
            
            this.updateBulkActionBar();
        }

        handleIndividualSelect(e) {
            const isChecked = $(e.target).prop('checked');
            const row = $(e.target).closest('tr');
            const id = $(e.target).val();
            
            if (isChecked) {
                row.addClass('selected');
                if (this.selectedItems.indexOf(id) === -1) {
                    this.selectedItems.push(id);
                }
            } else {
                row.removeClass('selected');
                this.selectedItems = this.selectedItems.filter(item => item !== id);
                $('.checkbox-select-all').prop('checked', false);
            }
            
            // Check if all items are selected
            const totalCheckboxes = $('tbody input[type="checkbox"][name="id[]"]:not(:disabled)').length;
            if (this.selectedItems.length === totalCheckboxes && totalCheckboxes > 0) {
                $('.checkbox-select-all').prop('checked', true);
            }
            
            this.updateBulkActionBar();
        }

        updateBulkActionBar() {
            const count = this.selectedItems.length;
            $('#selected-count').text(count);
            
            const toolbar = $('#bulk-action-bar');
            if (count > 0) {
                toolbar.css('display', 'block');
                // Force reflow to ensure transition works
                toolbar[0].offsetHeight;
                toolbar.addClass('show');
            } else {
                toolbar.removeClass('show');
                setTimeout(() => {
                    if (!toolbar.hasClass('show')) {
                        toolbar.css('display', 'none');
                    }
                }, 300); // Match transition duration
            }
        }

        clearSelection() {
            this.selectedItems = [];
            $('input[type="checkbox"]').prop('checked', false);
            $('.selected').removeClass('selected');
            this.updateBulkActionBar();
        }

        performBulkAction(action) {
            if (this.selectedItems.length === 0) {
                this.showNotification('Please select at least one item.', 'warning');
                return;
            }
            
            const confirmMessage = this.getConfirmMessage(action);
            
            if (confirm(confirmMessage)) {
                this.submitBulkAction(action);
            }
        }

        getConfirmMessage(action) {
            const count = this.selectedItems.length;
            switch (action) {
                case 'delete':
                    return `Are you sure you want to delete ${count} record(s)? This action cannot be undone.`;
                case 'online':
                    return `Set ${count} record(s) online?`;
                case 'offline':
                    return `Set ${count} record(s) offline?`;
                case 'duplicate':
                    return `Duplicate ${count} record(s)?`;
                default:
                    return `Perform bulk action on ${count} record(s)?`;
            }
        }

        showNotification(message, type = 'info') {
            // Simple notification - can be enhanced with a proper notification system
            const alertClass = type === 'warning' ? 'alert-warning' : 'alert-info';
            const notification = $(`
                <div class="alert ${alertClass} alert-dismissible fade show position-fixed" 
                     style="top: 20px; right: 20px; z-index: 1060; min-width: 300px;">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `);
            
            $('body').append(notification);
            setTimeout(() => {
                notification.fadeOut(300, () => notification.remove());
            }, 3000);
        }

        submitBulkAction(action) {
            // Clear any existing checkboxes in the form
            $('#bulkActionForm input[name="id[]"]').remove();
            
            // Add selected IDs to the form
            this.selectedItems.forEach((id) => {
                $('#bulkActionForm').append(`<input type="hidden" name="id[]" value="${id}">`);
            });
            
            // Set the action type
            $('#bulk-action-type').val(action);
            
            // Submit the form
            window.onbeforeunload = null;
            $('#bulkActionForm').submit();
        }
    }

    // Initialize when document is ready
    $(document).ready(() => {
        // Only initialize if we have the required elements
        if ($('#bulk-action-bar').length > 0 || $('.checkbox-select-all').length > 0) {
            new BulkActionHandler();
        }
    });

})(jQuery);
