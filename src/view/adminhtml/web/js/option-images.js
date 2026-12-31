/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

/**
 * Uploads the images of the options of an attribute. The images are assigned when the attribute is saved.
 */
/**
 * The response of the upload.
 *
 * @typedef {Object} UploadResponse
 * @property {(Number|String)} error the message, or 0
 * @property {String} full_path
 * @property {String} url
 */
define([
    'jquery',
    'mage/translate',
    'jquery-ui-modules/widget'
], function ($, $t) {
    'use strict';

    return $.widget('infrangible.optionImages', {
        options: {
            uploadUrl: '',
            formKey: '',
            rowSelector: '[data-role=option]'
        },

        /**
         * Listens to the file fields and buttons.
         */
        _create: function () {
            this._on({
                'change [data-role=file]': '_onFileSelected',
                'click [data-role=remove]': '_onRemove'
            });
        },

        /**
         * Uploads the selected file.
         *
         * @param {jQuery.Event} event
         */
        _onFileSelected: function (event) {
            const input = event.currentTarget,
                row = $(input).closest(this.options.rowSelector),
                data = new FormData();

            if (!input.files.length) {
                return;
            }

            data.append('image', input.files[0]);
            data.append('form_key', this.options.formKey);

            this._showError(row, '');

            $.ajax({
                url: this.options.uploadUrl,
                type: 'POST',
                data: data,
                dataType: 'json',
                contentType: false,
                processData: false,
                showLoader: true
            }).done(function (response) {
                this._onUploaded(row, response);
            }.bind(this)).fail(function () {
                this._showError(row, $t('The image could not be uploaded.'));
            }.bind(this)).always(function () {
                // the file is already uploaded and must not be sent again with the form
                input.value = '';
            });
        },

        /**
         * Shows the uploaded image.
         *
         * @param {jQuery} row
         * @param {UploadResponse} response
         */
        _onUploaded: function (row, response) {
            if (response.error || !response['full_path']) {
                this._showError(row, response.error || $t('The image could not be uploaded.'));

                return;
            }

            this._setImage(row, response['full_path'], $('<img>', {src: response.url, alt: ''}));
        },

        /**
         * Removes the image of an option.
         *
         * @param {jQuery.Event} event
         */
        _onRemove: function (event) {
            this._setImage($(event.currentTarget).closest(this.options.rowSelector), '', '');
        },

        /**
         * Changes the image of an option.
         *
         * @param {jQuery} row
         * @param {String} path
         * @param {(jQuery|String)} image
         */
        _setImage: function (row, path, image) {
            // only changed images are sent, because PHP limits the number of fields
            row.find('[data-role=path]').prop('disabled', false).val(path).trigger('change');
            row.find('[data-role=preview]').empty().append(image);
            row.find('[data-role=remove]').prop('hidden', path === '');
        },

        /**
         * Shows a message below the file field, or hides it.
         *
         * @param {jQuery} row
         * @param {String} message
         */
        _showError: function (row, message) {
            row.find('[data-role=error]').text(message).prop('hidden', message === '');
        }
    });
});
