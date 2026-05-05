<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* views-view--group-manage-members.html.twig */
class __TwigTemplate_941ca0400019a3606a71f6d89bcce03b extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'filter_block' => [$this, 'block_filter_block'],
        ];
        $this->sandbox = $this->env->getExtension(SandboxExtension::class);
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 35
        yield "
";
        // line 37
        $context["classes"] = ["view", ("view-" . \Drupal\Component\Utility\Html::getClass($this->sandbox->ensureToStringAllowed(        // line 39
($context["id"] ?? null), 39, $this->source))), ("view-id-" . $this->sandbox->ensureToStringAllowed(        // line 40
($context["id"] ?? null), 40, $this->source)), ("view-display-id-" . $this->sandbox->ensureToStringAllowed(        // line 41
($context["display_id"] ?? null), 41, $this->source)), ((        // line 42
($context["dom_id"] ?? null)) ? (("js-view-dom-id-" . $this->sandbox->ensureToStringAllowed(($context["dom_id"] ?? null), 42, $this->source))) : (""))];
        // line 45
        yield "
";
        // line 47
        $context["error_classes"] = [(((        // line 48
($context["display_id"] ?? null) == "page")) ? ("alert alert-info") : ("")), (((        // line 49
($context["display_id"] ?? null) != "page")) ? ("small card__block dropdown-header") : (""))];
        // line 52
        yield "
";
        // line 53
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->attachLibrary("socialbase/form--filter-membership"), "html", null, true);
        yield "

<div";
        // line 55
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["classes"] ?? null)], "method", false, false, true, 55), 55, $this->source), "html", null, true);
        yield ">
  ";
        // line 56
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["title_prefix"] ?? null), 56, $this->source), "html", null, true);
        yield "
  ";
        // line 57
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["title"] ?? null), 57, $this->source), "html", null, true);
        yield "
  ";
        // line 58
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["title_suffix"] ?? null), 58, $this->source), "html", null, true);
        yield "

  ";
        // line 60
        if (($context["header"] ?? null)) {
            // line 61
            yield "    <div class=\"row form-group-inline--right\">
      ";
            // line 62
            yield from $this->unwrap()->yieldBlock('filter_block', $context, $blocks);
            // line 78
            yield "    </div>
  ";
        }
        // line 80
        yield "
  ";
        // line 81
        if (($context["attachment_before"] ?? null)) {
            // line 82
            yield "    <div class=\"attachment attachment-before\">
      ";
            // line 83
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["attachment_before"] ?? null), 83, $this->source), "html", null, true);
            yield "
    </div>
  ";
        }
        // line 86
        yield "
  ";
        // line 87
        if ( !($context["empty"] ?? null)) {
            // line 88
            yield "    ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["rows"] ?? null), 88, $this->source), "html", null, true);
            yield "
  ";
        }
        // line 90
        yield "
  ";
        // line 91
        if (($context["empty"] ?? null)) {
            // line 92
            yield "
    <div";
            // line 93
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content_attributes"] ?? null), "addClass", [($context["error_classes"] ?? null)], "method", false, false, true, 93), 93, $this->source), "html", null, true);
            yield "\" role=\"alert\">
      <h4 class=\"sr-only\">";
            // line 94
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Informative message"));
            yield "</h4>
      ";
            // line 95
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["empty"] ?? null), 95, $this->source), "html", null, true);
            yield "
    </div>
  ";
        }
        // line 98
        yield "
  ";
        // line 99
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["pager"] ?? null), 99, $this->source), "html", null, true);
        yield "

  ";
        // line 101
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["attachment_after"] ?? null), 101, $this->source), "html", null, true);
        yield "
  ";
        // line 102
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["more"] ?? null), 102, $this->source), "html", null, true);
        yield "

  ";
        // line 104
        if (($context["footer"] ?? null)) {
            // line 105
            yield "    <div class=\"view-footer\">
      ";
            // line 106
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["footer"] ?? null), 106, $this->source), "html", null, true);
            yield "
    </div>
  ";
        }
        // line 109
        yield "
  ";
        // line 110
        if (($context["feed_icons"] ?? null)) {
            // line 111
            yield "    <div class=\"feed-icons\">
      ";
            // line 112
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["feed_icons"] ?? null), 112, $this->source), "html", null, true);
            yield "
    </div>
  ";
        }
        // line 115
        yield "</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["id", "display_id", "dom_id", "attributes", "title_prefix", "title", "title_suffix", "header", "attachment_before", "empty", "rows", "content_attributes", "pager", "attachment_after", "more", "footer", "feed_icons", "exposed", "view"]);        return; yield '';
    }

    // line 62
    public function block_filter_block($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 63
        yield "        <div class=\"right-auto\">
          <h4>
            ";
        // line 65
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["header"] ?? null), "result", [], "any", false, false, true, 65), 65, $this->source), "html", null, true);
        yield "
          </h4>
        </div>
        <div class=\"filter-block\">
          ";
        // line 69
        if (($context["exposed"] ?? null)) {
            // line 70
            yield "            <div class=\"view-filters form-group infinity-filter\">
              ";
            // line 71
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Showing"));
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["exposed"] ?? null), 71, $this->source), "html", null, true);
            yield " <span class=\"separate-text\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("of"));
            yield "</span> ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["view"] ?? null), "total_rows", [], "any", false, false, true, 71), 71, $this->source), "html", null, true);
            yield "
            </div>
          ";
        }
        // line 74
        yield "
          ";
        // line 75
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["header"] ?? null), "actions", [], "any", false, false, true, 75), 75, $this->source), "html", null, true);
        yield "
        </div>
      ";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "views-view--group-manage-members.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  224 => 75,  221 => 74,  209 => 71,  206 => 70,  204 => 69,  197 => 65,  193 => 63,  189 => 62,  182 => 115,  176 => 112,  173 => 111,  171 => 110,  168 => 109,  162 => 106,  159 => 105,  157 => 104,  152 => 102,  148 => 101,  143 => 99,  140 => 98,  134 => 95,  130 => 94,  126 => 93,  123 => 92,  121 => 91,  118 => 90,  112 => 88,  110 => 87,  107 => 86,  101 => 83,  98 => 82,  96 => 81,  93 => 80,  89 => 78,  87 => 62,  84 => 61,  82 => 60,  77 => 58,  73 => 57,  69 => 56,  65 => 55,  60 => 53,  57 => 52,  55 => 49,  54 => 48,  53 => 47,  50 => 45,  48 => 42,  47 => 41,  46 => 40,  45 => 39,  44 => 37,  41 => 35,);
    }

    public function getSourceContext()
    {
        return new Source("{#
/**
 * @file
 * Default theme implementation for main view template.
 *
 * Available variables:
 * - attributes: Remaining HTML attributes for the element.
 * - css_name: A css-safe version of the view name.
 * - css_class: The user-specified classes names, if any.
 * - header: The optional header.
 * - footer: The optional footer.
 * - rows: The results of the view query, if any.
 * - empty: The content to display if there are no rows.
 * - pager: The optional pager next/prev links to display.
 * - exposed: Exposed widget form/info to display.
 * - feed_icons: Optional feed icons to display.
 * - more: An optional link to the next page of results.
 * - title: Title of the view, only used when displaying in the admin preview.
 * - title_prefix: Additional output populated by modules, intended to be
 *   displayed in front of the view title.
 * - title_suffix: Additional output populated by modules, intended to be
 *   displayed after the view title.
 * - attachment_before: An optional attachment view to be displayed before the
 *   view content.
 * - attachment_after: An optional attachment view to be displayed after the
 *   view content.
 * - dom_id: Unique id for every view being printed to give unique class for
 *   Javascript.
 *
 * @see template_preprocess_views_view()
 *
 * @ingroup templates
 */
#}

{%
  set classes = [
    'view',
    'view-' ~ id|clean_class,
    'view-id-' ~ id,
    'view-display-id-' ~ display_id,
    dom_id ? 'js-view-dom-id-' ~ dom_id,
  ]
%}

{%
  set error_classes = [
    display_id == 'page' ? 'alert alert-info',
    display_id != 'page' ? 'small card__block dropdown-header',
  ]
%}

{{ attach_library('socialbase/form--filter-membership') }}

<div{{ attributes.addClass(classes) }}>
  {{ title_prefix }}
  {{ title }}
  {{ title_suffix }}

  {% if header %}
    <div class=\"row form-group-inline--right\">
      {% block filter_block %}
        <div class=\"right-auto\">
          <h4>
            {{ header.result }}
          </h4>
        </div>
        <div class=\"filter-block\">
          {% if exposed %}
            <div class=\"view-filters form-group infinity-filter\">
              {{ 'Showing'|t }} {{ exposed }} <span class=\"separate-text\">{{ 'of'|t }}</span> {{ view.total_rows }}
            </div>
          {% endif %}

          {{ header.actions }}
        </div>
      {% endblock %}
    </div>
  {% endif %}

  {% if attachment_before %}
    <div class=\"attachment attachment-before\">
      {{ attachment_before }}
    </div>
  {% endif %}

  {% if not empty %}
    {{ rows }}
  {% endif %}

  {% if empty %}

    <div{{ content_attributes.addClass(error_classes) }}\" role=\"alert\">
      <h4 class=\"sr-only\">{{ 'Informative message'|t }}</h4>
      {{ empty }}
    </div>
  {% endif %}

  {{ pager }}

  {{ attachment_after }}
  {{ more }}

  {% if footer %}
    <div class=\"view-footer\">
      {{ footer }}
    </div>
  {% endif %}

  {% if feed_icons %}
    <div class=\"feed-icons\">
      {{ feed_icons }}
    </div>
  {% endif %}
</div>
", "views-view--group-manage-members.html.twig", "themes/contrib/socialbase/templates/views/views-view--group-manage-members.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("set" => 37, "if" => 60, "block" => 62);
        static $filters = array("clean_class" => 39, "escape" => 53, "t" => 94);
        static $functions = array("attach_library" => 53);

        try {
            $this->sandbox->checkSecurity(
                ['set', 'if', 'block'],
                ['clean_class', 'escape', 't'],
                ['attach_library'],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
