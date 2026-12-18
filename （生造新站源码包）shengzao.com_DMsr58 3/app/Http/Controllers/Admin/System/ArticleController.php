<?php

namespace App\Http\Controllers\Admin\System;

use App\Http\Controllers\Admin\Common\CommonController; //继承共类
use App\Models\Column;
use App\Models\Article;
use App\Models\Keywords;
use App\Models\Moulds;
use App\Models\Fields;
use App\Models\Articlemfids;
use App\Models\Set;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class ArticleController extends CommonController
{
    /** cms_article 允许写入的真实列白名单（防止 request 里混入访问器字段 /appends 属性导致 SQL 报错） */
    protected static $allowedColumns = [
        'cid','title','slug','title_en','shorttitle','sort','flag','click',
        'writer','source','atlas','litpic','bigpic','keywords','keywords_en',
        'description','description_en','state','target','comment','autolink',
        'template_state','template','fabulous','is_delete','content','content_en',
        'created_at','updated_at',
    ];

    /** 把 request input 过滤为 allowedColumns 白名单内的字段 */
    protected function filterInput(array $data, bool $includeId = false): array
    {
        $allowed = self::$allowedColumns;
        if ($includeId) $allowed[] = 'id';
        return array_intersect_key($data, array_flip($allowed));
    }
    public function index(Request $request)
    {
        $column = new Column();
        $article = new Article();
        $column_list = $column->column();

        $cid = $request->input('cid', '');
        $state = $request->input('state', '');
        $created_at = $request->input('created_at', '');
        $key = $request->input('key', '');


        $list = $article->with('article_column')
            ->where(function ($query) use ($cid) {
                if ($cid != '') {
                    $cids = Column::getAllChildIds([$cid]);
                    $query->whereIn('cid', $cids);
                }
            })
            ->where(function ($query) use ($state) {
                if ($state != '') {
                    $query->where('state', $state);
                }
            })
            ->where(function ($query) use ($created_at) {
                if ($created_at != '') {
                    $time = explode('到', $created_at);
                    $query->whereBetween('created_at', [trim($time[0]) . ' 00:00:00', trim($time[1]) . " 23:59:59"]);
                }
            })
            ->where(function ($query) use ($key) {
                if ($key != '') {
                    $query->where('title', 'like', '%' . $key . '%');
                }
            })
            ->where('is_delete', '1')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(10);

        foreach ($list as $item) {
            $item->column = $item->article_column;
        }


        return view('Admin/System/Article/Article', ['column' => $column_list, 'list' => $list, 'cid' => $cid, 'state' => $state, 'created_at' => $created_at, 'key' => $key]);
    }


    public function article_create_view(Request $request)
    {

        $column = (new Column())->column();
        $thiscolumn = (new Column())->with('moulds')->find($request->id); # 当前这个类目
        $moldus = (new Moulds())->find($thiscolumn->mouldsid);
        $fields = (new Fields)->where('mouldsid', $thiscolumn->mouldsid)->get();

        $shtml = $this->article_models_html($fields);

        $set = new Set();
        $res = $set->first();
        if ($res != null) {
            $res = json_decode($res->set);
            view()->share('set', $res);
        }

        return view('Admin/System/Article/Article_create_view', ['column' => $column, 'thiscolumn' => $thiscolumn, 'shtml' => $shtml, 'moldus' => $moldus]);
    }

    public function article_models_html($data)
    {
        $shtml = '';
        foreach ($data as $item) {
            if ($item->fieldtype == 'input') {
                $manualAttr = '';
                $pdfBtn = '';
                $maxlen = 100;
                if ($item->fieldconfig === 'arccfg_manual') {
                    $maxlen = 255;
                    $manualAttr = ' id="manualPdf' . $item->id . '"';
                    $pdfBtn = '<button type="button" class="btnPdfUpload" data-input="manualPdf' . $item->id . '">Upload PDF</button><span class="pdfUploadTip"></span>';
                }
                $shtml .= <<<EOF
                <input type="hidden" name="custom[$item->id][conf_name]" value="$item->fieldconfig">
                <div class="input-row">
                    <label>
                        <span class="span-input-title">$item->fieldname</span>
                        <input type="text" class="input"{$manualAttr} placeholder="请输入" name="custom[$item->id][conf_value]"  maxlength="$maxlen">{$pdfBtn}
                    </label>
                </div>
EOF;
            }
            if (in_array($item->fieldtype, ['html', 'textarea'])) {
                $shtml .= <<<EOF
                <input type="hidden" name="custom[$item->id][conf_name]" value="$item->fieldconfig">
                <div class="input-row">
                    <label>
                        <span class="span-input-title">$item->fieldname</span>
                        <textarea class="textarea" placeholder="请输入" name="custom[$item->id][conf_value]" maxlength="255"></textarea>
                    </label>
                </div>
EOF;
            }
            if ($item->fieldtype == 'options') {
                $options = explode('|', $item->fieldtypeoption);
                $selectOptions = "";
                foreach ($options as $option) {
                    $selectOptions .= "<option value='" . $option . "'>" . $option . "</option>";
                }
                $selectHtml = "<select class='select-block' name='custom[$item->id][conf_value]'>";
                $selectHtml .= $selectOptions;
                $selectHtml .= "</select>";
                $shtml .= <<<EOF
                <input type="hidden" name="custom[$item->id][conf_name]" value="$item->fieldconfig">
                <div class="input-row">
                    <label>
                        <span class="span-input-title">$item->fieldname</span>
                        $selectHtml
                    </label>
                </div>
EOF;
            }

            if ($item->fieldtype == 'radio') {
                $radios = explode('|', $item->fieldtypeoption);
                $radiosGroups = "";
                foreach ($radios as $radio) {
                    $radiosGroups .= "<label class='input-radio mr-10'><input type='radio' name='custom[$item->id][conf_value]' value='$radio'><em></em><span>$radio</span>&emsp;</label>";
                }

                $shtml .= <<<EOF
                <input type="hidden" name="custom[$item->id][conf_name]" value="$item->fieldconfig">
                <div class="input-block pd-5-0-5-0 ">
                    <span class="span-input-title">$item->fieldname</span>
                    <div class="check-box-border">$radiosGroups</div>
                </div>
EOF;
            }

            if ($item->fieldtype == 'checkbox') {
                $checkboxs = explode('|', $item->fieldtypeoption);
                $checkboxsGroups = "";
                foreach ($checkboxs as $chb) {
                    $checkboxsGroups .= "<label class='input-checkbox mr-10'><input type='checkbox' name='custom[$item->id][conf_value]' value='$chb'><em></em><span>$chb&emsp;</span></label>";
                }

                $shtml .= <<<EOF
                <input type="hidden" name="custom[$item->id][conf_name]" value="$item->fieldconfig">
                <div class="input-block pd-5-0-5-0 ">
                    <span class="span-input-title">$item->fieldname</span>
                    <div class="check-box-border">$checkboxsGroups</div>
                </div>
EOF;
            }

            if ($item->fieldtype == 'time') {
                $shtml .= <<<EOF
                <input type="hidden" name="custom[$item->id][conf_name]" value="$item->fieldconfig">
                <div class="input-row">
                    <label>
                        <span class="span-input-title">$item->fieldname</span>
                        <input type="text" class="input dateico" placeholder="请输入" readonly id="$item->fieldconfig" name="custom[$item->id][conf_value]"  maxlength="100">
                    </label>
                </div>
                <script>
                    laydate.render({
                        elem: '#$item->fieldconfig',
                        theme: "#0ba360",
                        showBottom: false,
                        format: 'yyyy-MM-dd',
                        value: new Date(),
                    });
                </script>
EOF;
            }

            if ($item->fieldtype == 'timebetween') {
                $shtml .= <<<EOF
                <input type="hidden" name="custom[$item->id][conf_name]" value="$item->fieldconfig">
                <div class="input-row">
                    <label>
                        <span class="span-input-title">$item->fieldname</span>
                        <input type="text" class="input dateico" placeholder="请输入" readonly id="$item->fieldconfig" name="custom[$item->id][conf_value]"  maxlength="100">
                    </label>
                </div>
                <script>
                    laydate.render({
                        elem: '#$item->fieldconfig'
                        ,type: 'datetime'
                        ,range: true
                      });
                </script>
EOF;
            }

            if ($item->fieldtype == 'image') {
                $shtml .= <<<EOF
                <input type="hidden" name="custom[$item->id][conf_name]" value="$item->fieldconfig">
                <input type="hidden" name="custom[$item->id][conf_value]" class="_$item->fieldconfig">
                <div class="input-block pd-5-0-5-0 ">
                    <span class="span-input-title">$item->fieldname</span>
                    <label class="uploadImage">
                        <div class="placeholdertext $item->fieldconfig">请选择一张图片</div>
                        <span class="button-green button-2x"><i class="fa fa-image fa-fw"></i>&nbsp;上传</span>
                        <input type="file" style="display: none;" id="$item->fieldconfig" accept=".png, .jpg, .gif, .jpeg">
                    </label>
                    <span class="button-2x button-yellow _$item->fieldconfig" data-preview="imagepreview" data-targest="$item->fieldconfig"><i class="fa fa-search"></i></span>
                </div>
                <script>
                var $item->fieldconfig=$('#$item->fieldconfig');
                $item->fieldconfig.change(function(event) {
                    AjaxUploadImg(event);
                })
                </script>
EOF;
            }

            if ($item->fieldtype == 'images') {
                $shtml .= <<<EOF
                <input type="hidden" name="custom[$item->id][conf_name]" value="$item->fieldconfig">
                <div class="input-block pd-5-0-5-0">
                <span class="span-input-title">$item->fieldname</span>
                <div class="imagebox" id="$item->fieldconfig"></div>
                <label class="moreimage">
                    <span class="button-grey button-2x"><i class="fa fa-plus fa-fw"></i></span>
                    <input type="file" style="display: none;" onchange="AjaxUploadImgs(event,'#$item->fieldconfig',$item->id)" accept=".png, .jpg, .gif, .jpeg">
                </label>
            </div>
            <script>
                Sortable.create(document.getElementById("$item->fieldconfig"));
            </script>
EOF;
            }

            if ($item->fieldtype == 'richcontent') {
                $url = route('uploadimg.uploadimg_richtext');
                $el = "#$item->fieldconfig";
                $token = csrf_token();
                $shtml .= <<<EOF
                <input type="hidden" name="custom[$item->id][conf_name]" value="$item->fieldconfig">
                <div class="input-block pd-5-0-5-0">
                    <span class="span-input-title align-top">$item->fieldname</span>
                    <div class="textareacus"><textarea id="$item->fieldconfig" name="custom[$item->id][conf_value]"></textarea></div>
                </div>
                <script>
                var $item->fieldconfig = {
                    url: "$url",
                    el: "$el",
                    token: "$token"
                };
                content_text($item->fieldconfig);
                </script>
EOF;
            }
        }

        return $shtml;
    }

    public function article_update_view(Request $request, $id)
    {
        # 获取当前这篇文章
        $article = (new Article())->find($id);
        # 获取当前这个文章所处栏目
        $thiscolumn = (new Column())->with('moulds')->find($article->cid); # 当前这个类目
        # 获取当前这个栏目的文章拥有哪些自定义字段
        $fields = (new Fields)->where('mouldsid', $thiscolumn->mouldsid)->get();
        # 获取当前这个栏目的模型
        $moldus = (new Moulds())->find($thiscolumn->mouldsid);
        #获取下拉导航选项
        $column = (new Column())->column();
        # 获取当前文章下有多少自定义字段
        $articlemfids = (new Articlemfids)->where('aid', $article->id)->get();
        # 数据转字符串前台遍历模式

        foreach ($fields as $fitem) {
            foreach ($articlemfids as $aitem) {
                if ($fitem->fieldconfig == $aitem->conf_name) {
                    $fitem->fielddefaultvalue = $aitem->conf_value;
                }
            }
        }

        $shtml = $this->article_models_html_update($fields);

        $set = new Set();
        $res = $set->first();
        if ($res != null) {
            $res = json_decode($res->set);
            view()->share('set', $res);
        }

        return view('Admin/System/Article/Article_update_view', ['column' => $column, 'thiscolumn' => $thiscolumn, 'article' => $article, 'moldus' => $moldus, 'shtml' => $shtml]);
    }

    public function article_models_html_update($data)
    {
        $shtml = '';
        foreach ($data as $key => $item) {
            if ($item->fieldtype == 'input') {
                $manualAttr = '';
                $pdfBtn = '';
                $maxlen = 100;
                if ($item->fieldconfig === 'arccfg_manual') {
                    $maxlen = 255;
                    $manualAttr = ' id="manualPdf' . $key . '"';
                    $pdfBtn = '<button type="button" class="btnPdfUpload" data-input="manualPdf' . $key . '">Upload PDF</button><span class="pdfUploadTip"></span>';
                }
                $shtml .= <<<EOF
                <input type="hidden" name="custom[$key][conf_name]" value="$item->fieldconfig">
                <div class="input-row">
                    <label>
                        <span class="span-input-title">$item->fieldname</span>
                        <input type="text" class="input"{$manualAttr} placeholder="请输入" name="custom[$key][conf_value]" value="$item->fielddefaultvalue"  maxlength="$maxlen">{$pdfBtn}
                    </label>
                </div>
EOF;
            }
            if (in_array($item->fieldtype, ['html', 'textarea'])) {
                $shtml .= <<<EOF
                <input type="hidden" name="custom[$key][conf_name]" value="$item->fieldconfig">
                <div class="input-row">
                    <label>
                        <span class="span-input-title">$item->fieldname</span>
                        <textarea class="textarea" placeholder="请输入" name="custom[$key][conf_value]" maxlength="255">$item->fielddefaultvalue</textarea>
                    </label>
                </div>
EOF;
            }
            if ($item->fieldtype == 'options') {
                $options = explode('|', $item->fieldtypeoption);
                $selectOptions = "";
                foreach ($options as $option) {
                    if ($item->fielddefaultvalue == $option) {
                        $selected = "selected";
                    } else {
                        $selected = "";
                    }
                    $selectOptions .= "<option value='" . $option . "' $selected>" . $option . "</option>";
                }
                $selectHtml = "<select class='select-block' name='custom[$key][conf_value]'>";
                $selectHtml .= $selectOptions;
                $selectHtml .= "</select>";
                $shtml .= <<<EOF
                <input type="hidden" name="custom[$key][conf_name]" value="$item->fieldconfig">
                <div class="input-row">
                    <label>
                        <span class="span-input-title">$item->fieldname</span>
                        $selectHtml
                    </label>
                </div>
EOF;
            }

            if ($item->fieldtype == 'radio') {
                $radios = explode('|', $item->fieldtypeoption);
                $radiosGroups = "";
                foreach ($radios as $radio) {
                    if ($item->fielddefaultvalue == $radio) {
                        $checked = "checked";
                    } else {
                        $checked = "";
                    }
                    $radiosGroups .= "<label class='input-radio mr-10'><input type='radio' name='custom[$key][conf_value]' value='$radio' $checked><em></em><span>$radio</span>&emsp;</label>";
                }

                $shtml .= <<<EOF
                <input type="hidden" name="custom[$key][conf_name]" value="$item->fieldconfig">
                <div class="input-block pd-5-0-5-0 ">
                    <span class="span-input-title">$item->fieldname</span>
                    <div class="check-box-border">$radiosGroups</div>
                </div>
EOF;
            }

            if ($item->fieldtype == 'checkbox') {
                $checkboxs = explode('|', $item->fieldtypeoption);
                $checkboxsGroups = "";
                foreach ($checkboxs as $chb) {
                    $arr = explode("|", $item->fielddefaultvalue);
                    if (in_array($chb, $arr)) {
                        $checked = "checked='checked'";
                    } else {
                        $checked = "";
                    }
                    $checkboxsGroups .= "<label class='input-checkbox mr-10'><input type='checkbox'  name='custom[$key][conf_value]' value='$chb' $checked><em></em><span>$chb&emsp;</span></label>";
                }

                $shtml .= <<<EOF
                <input type="hidden" name="custom[$key][conf_name]" value="$item->fieldconfig">
                <div class="input-block pd-5-0-5-0 ">
                    <span class="span-input-title">$item->fieldname</span>
                    <div class="check-box-border">$checkboxsGroups</div>
                </div>
EOF;
            }

            if ($item->fieldtype == 'time') {
                $shtml .= <<<EOF
                <input type="hidden" name="custom[$key][conf_name]" value="$item->fieldconfig">
                <div class="input-row">
                    <label>
                        <span class="span-input-title">$item->fieldname</span>
                        <input type="text" class="input dateico" placeholder="请输入" readonly id="$item->fieldconfig" name="custom[$key][conf_value]" value="$item->fielddefaultvalue" maxlength="100">
                    </label>
                </div>
                <script>
                    laydate.render({
                        elem: '#$item->fieldconfig',
                        theme: "#0ba360",
                        showBottom: false,
                        format: 'yyyy-MM-dd',
                        value: new Date(),
                    });
                </script>
EOF;
            }

            if ($item->fieldtype == 'timebetween') {
                $shtml .= <<<EOF
                <input type="hidden" name="custom[$key][conf_name]" value="$item->fieldconfig">
                <div class="input-row">
                    <label>
                        <span class="span-input-title">$item->fieldname</span>
                        <input type="text" class="input dateico" placeholder="请输入" readonly id="$item->fieldconfig" name="custom[$key][conf_value]"  maxlength="100" value="$item->fielddefaultvalue">
                    </label>
                </div>
                <script>
                    laydate.render({
                        elem: '#$item->fieldconfig'
                        ,type: 'datetime'
                        ,range: true
                      });
                </script>
EOF;
            }

            if ($item->fieldtype == 'image') {
                $shtml .= <<<EOF
                <input type="hidden" name="custom[$key][conf_name]" value="$item->fieldconfig">
                <input type="hidden" name="custom[$key][conf_value]" class="_$item->fieldconfig" value="$item->fielddefaultvalue">
                <div class="input-block pd-5-0-5-0 ">
                    <span class="span-input-title">$item->fieldname</span>
                    <label class="uploadImage">
                        <div class="placeholdertext $item->fieldconfig">$item->fielddefaultvalue</div>
                        <span class="button-green button-2x"><i class="fa fa-image fa-fw"></i>&nbsp;上传</span>
                        <input type="file" style="display: none;" id="$item->fieldconfig" accept=".png, .jpg, .gif, .jpeg">
                    </label>
                    <span class="button-2x button-yellow _$item->fieldconfig" data-preview="imagepreview" data-targest="$item->fieldconfig" data-imgsrc="$item->fielddefaultvalue"><i class="fa fa-search"></i></span>
                </div>
                <script>
                var $item->fieldconfig=$('#$item->fieldconfig');
                $item->fieldconfig.change(function(event) {
                    AjaxUploadImg(event);
                })
                </script>
EOF;
            }

            if ($item->fieldtype == 'images') {
                if ($item->fielddefaultvalue != '') {
                    $images = explode("|", $item->fielddefaultvalue);
                    $imagesListHtml = '';
                    foreach ($images as $imgItem) {
                        $imagesListHtml .= <<<EOF
                        <div class="imgli">
                        <div class="ctbox">
                            <img src="$imgItem" data-preview="imagepreview" data-imgsrc="$imgItem">
                            <input type="hidden" name="custom[$key][conf_value][]" value="$imgItem">
                        </div>
                        <span class="remvoe"><i class="fa fa-times"></i></span>
                    </div>
EOF;
                    }
                } else {
                    $imagesListHtml = '';
                }

                $shtml .= <<<EOF
                <input type="hidden" name="custom[$key][conf_name]" value="$item->fieldconfig">
                <div class="input-block pd-5-0-5-0">
                <span class="span-input-title">$item->fieldname</span>
                <div class="imagebox" id="$item->fieldconfig">$imagesListHtml</div>
                <label class="moreimage">
                    <span class="button-grey button-2x"><i class="fa fa-plus fa-fw"></i></span>
                    <input type="file" style="display: none;" onchange="AjaxUploadImgs(event,'#$item->fieldconfig',$key)" accept=".png, .jpg, .gif, .jpeg">
                </label>
            </div>
            <script>
                Sortable.create(document.getElementById("$item->fieldconfig"));
            </script>
EOF;
            }

            if ($item->fieldtype == 'richcontent') {
                $url = route('uploadimg.uploadimg_richtext');
                $el = "#$item->fieldconfig";
                $token = csrf_token();
                $shtml .= <<<EOF
                <input type="hidden" name="custom[$key][conf_name]" value="$item->fieldconfig">
                <div class="input-block pd-5-0-5-0">
                    <span class="span-input-title align-top">$item->fieldname</span>
                    <div class="textareacus"><textarea id="$item->fieldconfig" name="custom[$key][conf_value]">$item->fielddefaultvalue</textarea></div>
                </div>
                <script>
                var $item->fieldconfig = {
                    url: "$url",
                    el: "$el",
                    token: "$token"
                };
                content_text($item->fieldconfig);
                </script>
EOF;
            }
        }

        return $shtml;
    }


    /**
     * URL Slug 规范化：仅保留小写字母、数字、短横线；重复时追加随机后缀
     */
    private function normalizeSlug($slug, $excludeId = null)
    {
        $slug = strtolower(trim((string) $slug));
        if ($slug === '') {
            return '';
        }
        $slug = preg_replace('/[^a-z0-9\-]+/', '-', $slug);
        $slug = trim(preg_replace('/-+/', '-', $slug), '-');
        $slug = substr($slug, 0, 170);
        if ($slug === '') {
            return '';
        }
        $query = Article::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '<>', $excludeId);
        }
        if ($query->exists()) {
            $slug = $slug . '-' . substr(md5(uniqid('', true)), 0, 6);
        }
        return $slug;
    }

    public function article_create(Request $request)
    {
        $data = $request->input();

        // 存在自定义字段
        if (isset($data['custom'])) {
            $custom = $data['custom'];
            unset($data['custom']);
        }

        $article = new Article();

        if (isset($data['atlas'])) {
            $data['atlas'] = json_encode($data['atlas']);
        }

        // 图片路径字段截断兜底（MySQL 严格模式下防止 VARCHAR 溢出）
        if (isset($data['litpic'])) {
            $data['litpic'] = substr($data['litpic'], 0, 255);
        }
        if (isset($data['bigpic'])) {
            $data['bigpic'] = substr($data['bigpic'], 0, 255);
        }

        if ($data['cid'] == '') {
            return ['state' => '0', 'info' => '创建失败，栏目必须选择'];
        }

        if ($data['title'] == '') {
            return ['state' => '0', 'info' => '创建失败，标题必须填写'];
        }
        // 标题不能重复
        $hastitle = $article->where('title', $data['title'])->count();
        if ($hastitle != 0) {
            return ['state' => '0', 'info' => '创建失败，标题存在重复的了'];
        }

        // URL Slug：留空则继续使用 ID 链接
        $data['slug'] = $this->normalizeSlug($data['slug'] ?? '');

        // 白名单过滤：只保留 cms_article 真实存在的列
        $data = $this->filterInput($data);

        $aid = $article->insertGetId($data);
        if ($aid) {
            if (isset($custom)) {
                foreach ($custom as $citemli) {
                    $conf_name = $citemli['conf_name'];
                    $conf_value = $citemli['conf_value'] ?? '';
                    if (is_array($conf_value)) {
                        $conf_value = implode('|', $conf_value);
                    }
                    $datax = [
                        'aid' => $aid,
                        'conf_name' => $conf_name,
                        'conf_value' => $conf_value,
                        'updated_at' => date('Y-m-d H:i:s', time())
                    ];
                    Articlemfids::insert($datax);
                }
            }

            parent::addLog("创建了一篇文档");  // 日志写入
            return response()->json(['state' => '2', 'info' => '创建成功', 'url' => route('article.index')]);
        } else {
            return response()->json(['state' => '0', 'info' => '创建失败，请联系管理员1']);
        }

        // try {
        //     DB::beginTransaction();

        //     DB::commit();

        // } catch (\Exception $e) {
        //     DB::rollback();
        //     return ['state' => '0', 'info' => $e];
        // }

    }

    // 更新
    public function article_update(Request $request)
    {
        $data = $request->input();
        $article = new Article();

        $id = $data['id'];

        if (isset($data['custom'])) {
            $custom = $data['custom'];
            unset($data['custom']);
        }


        unset($data['id']);

        if (isset($data['atlas'])) {
            $data['atlas'] = json_encode($data['atlas']);
        }

        // 图片路径字段截断兜底（MySQL 严格模式下防止 VARCHAR 溢出）
        if (isset($data['litpic'])) {
            $data['litpic'] = substr($data['litpic'], 0, 255);
        }
        if (isset($data['bigpic'])) {
            $data['bigpic'] = substr($data['bigpic'], 0, 255);
        }

        if ($data['cid'] == '') {
            return ['state' => '0', 'info' => '创建失败，栏目必须选择'];
        }

        if ($data['title'] == '') {
            return ['state' => '0', 'info' => '创建失败，标题必须填写'];
        }
        $data['updated_at'] = date('Y-m-d H:i:s', time());

        // URL Slug：留空则继续使用 ID 链接
        $data['slug'] = $this->normalizeSlug($data['slug'] ?? '', $id);

        // 中文内容（标题/简介/关键词/正文及详情图片）有改动时，旧的英文副本 *_en 已过期：
        // 清空对应字段，让前台回退到最新中文内容，再由页面的 Google Translate 自动翻译成英文
        $oldRow = $article->newQuery()->where('id', $id)->first(['title', 'description', 'keywords', 'content']);
        $oldRaw = $oldRow ? $oldRow->getAttributes() : [];
        foreach (['title', 'description', 'keywords', 'content'] as $bilingualField) {
            if (!array_key_exists($bilingualField, $data)) {
                continue;
            }
            $oldValue = isset($oldRaw[$bilingualField]) ? (string) $oldRaw[$bilingualField] : '';
            if ($oldValue !== (string) $data[$bilingualField]) {
                $data[$bilingualField . '_en'] = '';
            }
        }

        // 白名单过滤：只保留 cms_article 真实存在的列（防止 processed_content 等 appends 字段混入）
        $data = $this->filterInput($data);

        $res = $article->where('id', $id)->update($data);
        if ($res) {
            if (isset($custom)) {
                foreach ($custom as $citemli) {
                    $conf_name = $citemli['conf_name'];
                    $conf_value = $citemli['conf_value'] ?? '';
                    if (is_array($conf_value)) {
                        $conf_value = implode('|', $conf_value);
                    }
                    $record = Articlemfids::where('aid', $id)->where('conf_name', $conf_name)->first();
                    if ($record) {
                        Articlemfids::where('aid', $id)->where('conf_name', $conf_name)->update([ 'conf_value'=>$conf_value ]);
                    } else {
                        Articlemfids::insert([
                            'aid'=>$id,
                            'conf_name'=>$conf_name,
                            'conf_value'=>$conf_value,
                            'created_at'=>date('Y-m-d H:i:s', time()),
                            'updated_at'=>date('Y-m-d H:i:s', time()),
                        ]);
                    }
                }
            }
            parent::addLog("更新了一篇文档");  // 日志写入
            return response()->json(['state' => '2', 'info' => '修改成功', 'url' => route('article.index')]);
        } else {
            return response()->json(['state' => '0', 'info' => '修改失败，请联系管理员']);
        }
    }

    // 删除一个 软删除
    public function article_delete_one(Request $request)
    {
        $id = $request->input('id');
        $article = new Article();
        $res = $article->where('id', $id)->update(['is_delete' => '0']);
        if ($res) {
            parent::addLog("删除了一篇文档，放到了回收站");  // 日志写入
            return ['state' => '2', 'info' => '删除成功', 'url' => route('article.index')];
        } else {
            return ['state' => '0', 'info' => '删除失败，请联系管理员'];
        }
    }

    // 批量删除
    public function article_delete(Request $request)
    {
        $data = $request->input();
        $article = new Article();
        $res = $article->whereIn('id', $data['id'])->update(['is_delete' => '0']);
        if ($res) {
            parent::addLog("批量删除了文档");  // 日志写入
            return ['state' => '1', 'info' => '删除成功'];
        } else {
            return ['state' => '0', 'info' => '删除失败'];
        }
    }


    // 批量下架
    public function article_close(Request $request)
    {
        $data = $request->input();
        $article = new Article();
        $res = $article->whereIn('id', $data['id'])->update(['state' => '0']);
        if ($res) {
            parent::addLog("批量下架了文档");  // 日志写入
            return ['state' => '1', 'info' => '下架成功'];
        } else {
            return ['state' => '0', 'info' => '下架失败'];
        }
    }

    // 批量上架
    public function article_on(Request $request)
    {
        $data = $request->input();
        $article = new Article();
        $res = $article->whereIn('id', $data['id'])->update(['state' => '1']);
        if ($res) {
            parent::addLog("批量上架了文档");  // 日志写入
            return ['state' => '1', 'info' => '上架成功'];
        } else {
            return ['state' => '0', 'info' => '上架失败'];
        }
    }



    // 回收站
    public function article_recycle_view(Request $request)
    {
        $column = new Column();
        $article = new Article();
        $column_list = $column->column();

        $cid = $request->input('cid', '');
        $state = $request->input('state', '');
        $created_at = $request->input('created_at', '');
        $key = $request->input('key', '');

        $list = $article->with('article_column')
            ->where(function ($query) use ($cid) {
                if ($cid != '') {
                    $cids = Column::getAllChildIds([$cid]);
                    $query->whereIn('cid', $cids);
                }
            })
            ->where(function ($query) use ($state) {
                if ($state != '') {
                    $query->where('state', $state);
                }
            })
            ->where(function ($query) use ($created_at) {
                if ($created_at != '') {
                    $time = explode('到', $created_at);
                    $query->whereBetween('created_at', [trim($time[0]), trim($time[1])]);
                }
            })
            ->where(function ($query) use ($key) {
                if ($key != '') {
                    $query->where('title', 'like', '%' . $key . '%');
                }
            })
            ->where('is_delete', '0')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        foreach ($list as $item) {
            $item->column = $item->article_column;
        }

        return view('Admin/System/Article/Article_recycle', ['column' => $column_list, 'list' => $list, 'cid' => $cid, 'state' => $state, 'created_at' => $created_at, 'key' => $key]);
    }

    public function article_recycle(Request $request)
    {
        $data = $request->input();
        $article = new Article();
        $res = $article->whereIn('id', $data['id'])->update(['is_delete' => '1', 'state' => '0']);
        if ($res) {
            parent::addLog("批量还原了文档");  // 日志写入
            return ['state' => '1', 'info' => '还原成功'];
        } else {
            return ['state' => '0', 'info' => '还原失败，请联系管理员'];
        }
    }

    public function article_recycle_one(Request $request)
    {
        $id = $request->input('id');
        $article = new Article();
        $res = $article->where('id', $id)->update(['is_delete' => '1', 'state' => '0']);
        if ($res) {
            parent::addLog("还原了一篇文档");  // 日志写入
            return ['state' => '2', 'info' => '还原成功', 'url' => route('article.article_recycle_view')];
        } else {
            return ['state' => '0', 'info' => '还原失败，请联系管理员'];
        }
    }

    public function article_destory(Request $request)
    {
        $data = $request->input();
        $article = new Article();
        $keywords = new Keywords();
        $res = $article->where('is_delete', '0')->count();
        if ($res == 0) {
            return ['state' => '2', 'info' => '彻底删除失败，回收站没有文档了', 'url' => route('article.article_recycle_view')];
        }
        $res = $article->whereIn('id', $data['id'])->delete();
        if ($res) {
            $keywords->whereIn('aid', $data['id'])->delete();
            parent::addLog("彻底删除了回收站的一批文档");  // 日志写入
            return ['state' => '1', 'info' => '彻底删除成功'];
        } else {
            return ['state' => '0', 'info' => '彻底删除失败，请联系管理员'];
        }
    }

    public function article_destory_all()
    {
        $article = new Article();
        $keywords = new Keywords();
        $del_arr = $article->where('is_delete', '0')->pluck('id')->toArray();
        if (count($del_arr) == 0) { //不存在数据
            return ['state' => '2', 'info' => '彻底删除失败，回收站没有文档了', 'url' => route('article.article_recycle_view')];
        }
        $res = $article->where('is_delete', '0')->delete();

        # 删除关联的模型字段
        (new Articlemfids)->whereIn('aid',$del_arr)->delete();
        $keywords->whereIn('aid', $del_arr)->delete();
        if ($res) {
            parent::addLog("彻底清空了回收站");  // 日志写入
            return ['state' => '2', 'info' => '彻底删除成功', 'url' => route('article.article_recycle_view')];
        } else {
            return ['state' => '0', 'info' => '彻底删除失败，请联系管理员'];
        }
    }
}
