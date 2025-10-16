class AjaxRequest{

    headers = [];

    setAction(action)
    {
        this.action = action;
        return this;
    }

    setMethod(method)
    {
        this.method = method;
        return this;
    }

    setFormData(formData)
    {
        this.formData = formData;
        return this;
    }

    setHeaders(headers)
    {
        this.headers = headers;
        return this;
    }

    setGlobalStatus(status){
        this.status = status;
        return this;
    }

    setForm(formObjectOrId)
    {
        let form = $(formObjectOrId);
        let formData = new FormData();
        let formDataArray = form.serializeArray();
        for (let i = 0; i < formDataArray.length; i++) {

            let formDataItem = formDataArray[i];
            var formDataItemVal = formDataItem.value;
            formData.append(formDataItem.name, formDataItemVal);
        }

        this.formData = formData;
        this.method = form.attr('method');
        this.action = form.attr('action');
        return this;
    }

    setActionButton(buttonObjectOrId)
    {
        let object = $(buttonObjectOrId);
        this.formSubmitButton = object;
        this.buttonOriginalText = object.html();
        if(typeof object.data('loading') != 'undefined')
        {
            this.buttonProgressText = object.data('loading');
        }else
        {
            this.buttonProgressText = '<span class="ft ft-loader"></span> Processing..';
        }
        return this;
    }

    setCard(cardObjectOrId)
    {
        this.formCard = $(cardObjectOrId);
        return this;
    }

    setCallback(callback)
    {
        this.callback = callback;
        return this;
    }

    addBlob(blob)
    {
        if(this.formdata)
        {
            this.formdata.append(blob);
        }
    }

    blockCard(formCard)
    {
        if(formCard)
        {
            formCard.block({
                message: '<div class="ft-refresh-cw icon-spin font-medium-2"></div>',
                overlayCSS: {
                    backgroundColor: '#fff',
                    opacity: 0.8,
                    cursor: 'wait'
                },
                css: {
                    border: 0,
                    padding: 0,
                    backgroundColor: 'transparent'
                }
            });
        }
    }

    unblockCard(formCard)
    {
        if(formCard)
        {
            formCard.unblock();
        }
    }

    blockButton(formSubmitButton)
    {
        if(formSubmitButton)
        {
            formSubmitButton.html(this.buttonProgressText);
            formSubmitButton.prop('disabled', true);
        }
    }

    unblockButton(formSubmitButton){
        if(formSubmitButton)
        {
            formSubmitButton.html(this.buttonOriginalText);
            formSubmitButton.prop('disabled', false);
        }
    }

    send()
    {
        if (this.action && this.method)
        {
            let callback = this.callback;
            let classObj = this;

            classObj.blockButton(classObj.formSubmitButton);
            classObj.blockCard(classObj.formCard);
            $.ajax({
                method: classObj.method,
                url: classObj.action,
                data: classObj.formData,
                processData: false,
                contentType: false,
                headers: classObj.headers,
                global: this.status,
                success: function (data)
                {
                    if (data)
                    {
                        if (callback && typeof callback === "function")
                        {
                            callback(data);
                        }
                    }
                    else
                    {
                        notificationError('Something went wrong! please try again.')
                    }
                },
                complete: function()
                {
                    classObj.unblockCard(classObj.formCard);
                    classObj.unblockButton(classObj.formSubmitButton);
                    classObj.headers = [];
                },
                error: function (data)
                {
                    printErrorMsg(data.responseJSON.errors);
                    $(window).scrollTop(0);
                }
            })
        }
        else
        {
            alert('Please set action, method and formData before sending the ajax request.');
            return false;
        }
    }
}

// webpack support
if (typeof module !== 'undefined' && typeof module.exports !== 'undefined') {
    module.exports = AjaxRequest;
}
