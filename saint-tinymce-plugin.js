(function() {
    tinymce.create('tinymce.plugins.saint_cita', {
        init : function(ed, url) {
            ed.addButton('saint_cita', {
                text : '»» Añadir Caja Violeta ««',
                onclick : function() {
                    ed.windowManager.open({
                        title: 'Insertar Caja de Cita',
                        body: [
                            {type: 'textbox', name: 'content', label: 'Texto', multiline: true, minWidth: 500, minHeight: 200},
                            {type: 'listbox', name: 'align', label: 'Alineación', 
                                values: [
                                    {text: 'Izquierda', value: 'left'},
                                    {text: 'Derecha', value: 'right'}
                                ]
                            },
                            {type: 'textbox', name: 'color', label: 'Color de Fondo (hex)', value: '#634877'}
                        ],
                        onsubmit: function(e) {
                            ed.insertContent('[cita_caja align="'+ e.data.align +'" color="'+ e.data.color +'"]'+ e.data.content +'[/cita_caja]');
                        }
                    });
                }
            });
        }
    });
    tinymce.PluginManager.add('saint_cita', tinymce.plugins.saint_cita);
})();
