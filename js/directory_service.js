var formatDirectoryYesNo = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        value = col.text();
    value = value == 1 ? i18n.t('yes') :
        (value === '0' ? i18n.t('no') : '');
    col.html(value);
}
