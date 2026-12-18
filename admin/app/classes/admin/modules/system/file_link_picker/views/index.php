<?php

/**
 * @var \vakata\views\View $this
 * @var \vakata\intl\Intl $intl
 * @var \vakata\http\Uri $url
 * @var string $cspNonce
 * @var string $name
 * @var array<string,string> $languages
 * @var \webadmin\components\html\Table $uploadsTable
 */
?>
<?php $this->layout('webadmin::main'); ?>
<input name="pages-lang" type="hidden" value="<?= $this->e(key($languages) ?? '') ?>">

<div class="ui placeholder segment">
    <div class="ui two column very relaxed stackable grid">
        <div class="column">
            <div class="ui icon input">
                <input placeholder="<?= $this->e($intl('pages.templates.search.title')) ?>" type="text" name="tree-search">
                <i class="search icon"></i>
            </div>
            <div class="pages-tree"></div>
        </div>
        <div class="ui vertical divider">
            <?= $this->e($intl('or')) ?>
        </div>
        <div class="middle aligned column">
            <div class="ui center aligned basic segment">
                <div class="ui  button switch-to-uploads">
                    <i class="file icon"></i>
                    <?= $intl('file_link_picker.show_files_list') ?>
                </div>

                <div class="ui horizontal divider">
                    <?= $this->e($intl('or')) ?>
                </div>
                <div class="ui left aligned basic segment">
                    <h2>Търсене в документи</h2>
                </div>
                <div class="ui fluid search selection dropdown" id="remote-dropdown">
                    <input type="hidden" name="user_selection">
                    <i class="dropdown icon"></i>
                    <div class="default text">Търсене на документ...</div>
                    <div class="menu">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script nonce="<?= $this->e($cspNonce) ?>">
if (window.parent && window.parent !== window.self) {
    console.log(window.parent);

    const inputElement = window.parent.document.querySelector('input[name="pages-lang"]');
    var lang = "bg";
    if(inputElement) {
       lang = inputElement.value == 1 ? "bg" : "en";
    }

    $('#remote-dropdown').dropdown({
        minCharacters: 2,
        forceSelection: false,
        selectOnKeydown: false,
        filterRemoteData: false,
        
        apiSettings: {
            url: '<?= $url('/documents/getJSON') ?>?q={query}',
            throttle: 400,
            cache: false, 
            onResponse: function(serverResponse) {
                var response = {
                    results: []
                };
                
                $.each(serverResponse.results, function(index, item) {
                    response.results.push({
                        name: item.name,      
                        value: item.value
                    });
                });
            
                return response;
            }
        },
        onChange: function(value, text, $selectedItem) {
            selectedPromise.when({
                'id': value,
                'url': "/"+lang+"/documents/" + value,
                'title': text
            });
        }
    });

    // tree menu search
    var to = null,
        last = null;
    $('[name="tree-search"]').keyup(function(e) {
        if (to) {
            clearTimeout(to);
        }
        to = setTimeout(function() {
            var v = $('[name="tree-search"]').val();
            if (last !== v) {
                $('.pages-tree').jstree(true).search(v);
                last = v;
            }
        }, 500);
    });

    $('.pages-tree')
        .jstree({
            'core': {
                'data': {
                    'url': "<?= $url($name . '/node') ?>",
                    'data': function(node) {
                        return {
                            'id': node.id,
                            'lang': $('input[name="pages-lang"]').val()
                        };
                    },
                    'dataType': 'json',
                    'type': 'GET'
                },
                'animation': 0,
                'strings': {
                    'Loading ...': '<?= $this->e($intl('pages.texts.loading')) ?>'
                },
                'themes': {
                    'variant': 'large',
                    'stripes': true
                },
                'worker': false
            },
            'search': {
                'show_only_matches': true,
                'ajax': {
                    'url': "<?= $url($name . '/search') ?>",
                    'data': {
                        'lang': $('input[name="pages-lang"]').val()
                    },
                    'type': 'GET'
                }
            },
            'massload': {
                'url': "<?= $url($name . '/nodes') ?>",
                'data': function(ids) {
                    return {
                        'id': ids.join(','),
                        'lang': $('input[name="pages-lang"]').val()
                    };
                },
                'dataType': 'json',
                'type': 'GET'
            },
            'plugins': ['search', 'massload']
        }).on('changed.jstree ready.jstree', function(e, data) {
            data.selected = data.instance.get_selected();
            if (data.selected.length == 1) {
                $.ajax({
                    "type": 'GET',
                    "url": "<?= $url($name . '/data') ?>",
                    "data": {
                        'id': data.selected[0],
                        'lang': $('input[name="pages-lang"]').val()
                    }
                }).done(function(d) {
                    selectedPromise.when({
                        'id': d.id,
                        'url': "/" + d.url.replace('/*', ''),
                        'title': d.title
                    });
                });
            }
        });

    var selectedPromise = {
        cbks: [],
        then: function(cb) {
            this.cbks.push(cb);
        },
        when: function(value) {
            this.cbks.forEach(function(v) {
                v.call(this, value);
            });
        }
    };
    $('body').addClass('no-menu').addClass('inside-modal');
    $('.switch-to-uploads').click(function() {
        selectedPromise.when({
            'change': 1,
            'url': "<?= $url('uploads') . '#add' ?>",
        });
    });
}
</script>