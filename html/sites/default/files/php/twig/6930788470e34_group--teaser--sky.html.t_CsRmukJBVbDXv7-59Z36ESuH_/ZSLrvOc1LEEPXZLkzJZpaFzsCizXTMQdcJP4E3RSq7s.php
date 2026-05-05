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

/* themes/contrib/socialblue/templates/group/group--teaser--sky.html.twig */
class __TwigTemplate_9a2797687a9ad6057cfc177debd8d264 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'card_image' => [$this, 'block_card_image'],
            'card_teaser_type' => [$this, 'block_card_teaser_type'],
            'card_title' => [$this, 'block_card_title'],
            'card_body' => [$this, 'block_card_body'],
            'card_actionbar' => [$this, 'block_card_actionbar'],
        ];
        $this->sandbox = $this->env->getExtension(SandboxExtension::class);
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 42
        yield "
";
        // line 43
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->attachLibrary("socialbase/teaser"), "html", null, true);
        yield "

";
        // line 46
        $context["classes"] = ["card", "teaser", (( !$this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source,         // line 49
($context["content"] ?? null), "field_group_image", [], "any", false, false, true, 49), 49, $this->source))) ? ("no-image") : (""))];
        // line 52
        yield "
<div";
        // line 53
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["classes"] ?? null)], "method", false, false, true, 53), 53, $this->source), "html", null, true);
        yield ">

  <div class='teaser__image' aria-hidden=\"true\">
    ";
        // line 56
        yield from $this->unwrap()->yieldBlock('card_image', $context, $blocks);
        // line 59
        yield "
    ";
        // line 60
        yield from $this->unwrap()->yieldBlock('card_teaser_type', $context, $blocks);
        // line 74
        yield "  </div>

  <div class='teaser__body'>
    <div class=\"teaser__content\">

      ";
        // line 79
        yield from $this->unwrap()->yieldBlock('card_title', $context, $blocks);
        // line 97
        yield "
      ";
        // line 98
        yield from $this->unwrap()->yieldBlock('card_body', $context, $blocks);
        // line 132
        yield "    </div>

    <div class=\"card__actionbar\">
      ";
        // line 135
        yield from $this->unwrap()->yieldBlock('card_actionbar', $context, $blocks);
        // line 148
        yield "    </div>

  </div>
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["content", "attributes", "url", "group_type_icon", "title_prefix", "title_attributes", "closed_group_lock", "secret_group_shield", "label", "title_suffix", "group_members", "joined"]);        return; yield '';
    }

    // line 56
    public function block_card_image($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 57
        yield "      ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_group_image", [], "any", false, false, true, 57), 57, $this->source), "html", null, true);
        yield "
    ";
        return; yield '';
    }

    // line 60
    public function block_card_teaser_type($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 61
        yield "      <a href=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["url"] ?? null), 61, $this->source), "html", null, true);
        yield "\">
        <div class=\"teaser__teaser-type\">
          <svg class=\"teaser__teaser-type-icon\">
            <title>";
        // line 64
        echo t("Group", array());
        yield "</title>
          ";
        // line 65
        if (($context["group_type_icon"] ?? null)) {
            // line 66
            yield "              <use xlink:href=\"#";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["group_type_icon"] ?? null), 66, $this->source), "html", null, true);
            yield "\"></use>
          ";
        } else {
            // line 68
            yield "              <use xlink:href=\"#icon-group-white\"></use>
          ";
        }
        // line 70
        yield "          </svg>
        </div>
      </a>
    ";
        return; yield '';
    }

    // line 79
    public function block_card_title($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 80
        yield "        ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["title_prefix"] ?? null), 80, $this->source), "html", null, true);
        yield "
        <h4";
        // line 81
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["title_attributes"] ?? null), 81, $this->source), "html", null, true);
        yield " class=\"teaser__title\">
          ";
        // line 82
        if (($context["closed_group_lock"] ?? null)) {
            // line 83
            yield "            <svg class=\"icon-gray icon-small\" aria-hidden=\"true\">
              <title>";
            // line 84
            echo t("Closed group", array());
            yield "</title>
              <use xlink:href=\"#icon-lock\"></use>
            </svg>
          ";
        } elseif (        // line 87
($context["secret_group_shield"] ?? null)) {
            // line 88
            yield "            <svg class=\"icon-gray icon-small\" aria-hidden=\"true\">
              <title>";
            // line 89
            echo t("Secret group", array());
            yield "</title>
              <use xlink:href=\"#icon-shield\"></use>
            </svg>
          ";
        }
        // line 93
        yield "          <a href=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["url"] ?? null), 93, $this->source), "html", null, true);
        yield "\" rel=\"bookmark\">";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["label"] ?? null), 93, $this->source), "html", null, true);
        yield "</a>
        </h4>
        ";
        // line 95
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["title_suffix"] ?? null), 95, $this->source), "html", null, true);
        yield "
      ";
        return; yield '';
    }

    // line 98
    public function block_card_body($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 99
        yield "        <div class=\"teaser__content-line\">
        ";
        // line 100
        if ( !Twig\Extension\CoreExtension::testEmpty(($context["group_members"] ?? null))) {
            // line 101
            yield "          <div class=\"badge teaser__badge\">
            <span class=\"badge__container\">
              <svg class=\"badge__icon\">
                <title>";
            // line 104
            echo t("Number of group members", array());
            yield "</title>
                <use xlink:href=\"#icon-group\"></use>
              </svg>
              <span class=\"badge__label\">
                <span> ";
            // line 108
            echo \Drupal::translation()->formatPlural(abs(($context["group_members"] ?? null)), "1 member", "@count members", array());
            yield "</span>
              </span>
            </span>
            </div>
        ";
        }
        // line 113
        yield "        </div>
        ";
        // line 114
        if (($this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_group_location", [], "any", false, false, true, 114)) || $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_group_address", [], "any", false, false, true, 114)))) {
            // line 115
            yield "          <div class=\"teaser__content-line\">
            <svg class=\"teaser__content-type-icon\" aria-hidden=\"true\">
              <title>";
            // line 117
            echo t("Located at:", array());
            yield "</title>
              <use xlink:href=\"#icon-location\"></use>
            </svg>
            <span class=\"teaser__content-text\">
              <span class=\"sr-only\">";
            // line 121
            echo t("located at:", array());
            yield " </span>
              ";
            // line 122
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_group_location", [], "any", false, false, true, 122), 122, $this->source), "html", null, true);
            yield "
              ";
            // line 123
            if (( !Twig\Extension\CoreExtension::testEmpty($this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_group_location", [], "any", false, false, true, 123))) &&  !Twig\Extension\CoreExtension::testEmpty($this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_group_address", [], "any", false, false, true, 123))))) {
                // line 124
                yield "                <span class=\"sr-only\">, </span>
                <span aria-hidden=\"true\"> &bullet; </span>
              ";
            }
            // line 127
            yield "              ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "field_group_address", [], "any", false, false, true, 127), 127, $this->source), "html", null, true);
            yield "
            </span>
          </div>
        ";
        }
        // line 131
        yield "      ";
        return; yield '';
    }

    // line 135
    public function block_card_actionbar($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 136
        yield "        ";
        if (($context["joined"] ?? null)) {
            // line 137
            yield "          <span class=\"badge teaser__badge badge-default\">
            ";
            // line 138
            echo t("You have joined", array(), ["context" => "Is a member"]);
            // line 139
            yield "          </span>
        ";
        }
        // line 141
        yield "
        <a href=\"";
        // line 142
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["url"] ?? null), 142, $this->source), "html", null, true);
        yield "\" class=\"card__link\" title=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["label"] ?? null), 142, $this->source), "html", null, true);
        yield "\">
          ";
        // line 143
        echo t("Read more", array());
        // line 144
        yield "          <span class=\"visually-hidden\">";
        echo t("about @label", array("@label" => ($context["label"] ?? null), ));
        yield " </span>
        </a>

      ";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "themes/contrib/socialblue/templates/group/group--teaser--sky.html.twig";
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
        return array (  301 => 144,  299 => 143,  293 => 142,  290 => 141,  286 => 139,  284 => 138,  281 => 137,  278 => 136,  274 => 135,  269 => 131,  261 => 127,  256 => 124,  254 => 123,  250 => 122,  246 => 121,  239 => 117,  235 => 115,  233 => 114,  230 => 113,  222 => 108,  215 => 104,  210 => 101,  208 => 100,  205 => 99,  201 => 98,  194 => 95,  186 => 93,  179 => 89,  176 => 88,  174 => 87,  168 => 84,  165 => 83,  163 => 82,  159 => 81,  154 => 80,  150 => 79,  142 => 70,  138 => 68,  132 => 66,  130 => 65,  126 => 64,  119 => 61,  115 => 60,  107 => 57,  103 => 56,  93 => 148,  91 => 135,  86 => 132,  84 => 98,  81 => 97,  79 => 79,  72 => 74,  70 => 60,  67 => 59,  65 => 56,  59 => 53,  56 => 52,  54 => 49,  53 => 46,  48 => 43,  45 => 42,);
    }

    public function getSourceContext()
    {
        return new Source("{#
/**
 * @file
 * Default theme implementation to display a group.
 *
 * Available variables:
 * - group: The group entity with limited access to object properties and
 *   methods. Only \"getter\" methods (method names starting with \"get\", \"has\",
 *   or \"is\") and a few common methods such as \"id\" and \"label\" are available.
 *   Calling other methods (such as group.delete) will result in an exception.
 * - label: The title of the group.
 * - content: All group items. Use {{ content }} to print them all,
 *   or print a subset such as {{ content.field_example }}. Use
 *   {{ content|without('field_example') }} to temporarily suppress the
 *   printing of a given child element.
 * - url: Direct URL of the current group.
 * - attributes: HTML attributes for the containing element.
 *   The attributes.class element may contain one or more of the following
 *   classes:
 *   - group: The current template type (also known as a \"theming hook\").
 *   - group--[type]: The current group type. For example, if the group is a
 *     \"Classroom\" it would result in \"group--classroom\". Note that the machine
 *     name will often be in a short form of the human readable label.
 *   - group--[view_mode]: The View Mode of the group; for example, a
 *     teaser would result in: \"group--teaser\", and full: \"group--full\".
 * - title_attributes: Same as attributes, except applied to the main title
 *   tag that appears in the template.
 * - content_attributes: Same as attributes, except applied to the main
 *   content tag that appears in the template.
 * - title_prefix: Additional output populated by modules, intended to be
 *   displayed in front of the main title tag that appears in the template.
 * - title_suffix: Additional output populated by modules, intended to be
 *   displayed after the main title tag that appears in the template.
 * - view_mode: View mode; for example, \"teaser\" or \"full\".
 * - page: Flag for the full page state. Will be true if view_mode is 'full'.
 *
 * @see template_preprocess_group()
 *
 * @ingroup themeable
 */
#}

{{ attach_library('socialbase/teaser')}}

{%
  set classes = [
  'card',
  'teaser',
  not content.field_group_image|render ? 'no-image'
]
%}

<div{{ attributes.addClass(classes) }}>

  <div class='teaser__image' aria-hidden=\"true\">
    {% block card_image %}
      {{ content.field_group_image }}
    {% endblock %}

    {% block card_teaser_type %}
      <a href=\"{{ url }}\">
        <div class=\"teaser__teaser-type\">
          <svg class=\"teaser__teaser-type-icon\">
            <title>{% trans %}Group{% endtrans %}</title>
          {% if group_type_icon %}
              <use xlink:href=\"#{{- group_type_icon -}}\"></use>
          {% else %}
              <use xlink:href=\"#icon-group-white\"></use>
          {% endif %}
          </svg>
        </div>
      </a>
    {% endblock %}
  </div>

  <div class='teaser__body'>
    <div class=\"teaser__content\">

      {% block card_title %}
        {{ title_prefix }}
        <h4{{ title_attributes }} class=\"teaser__title\">
          {% if closed_group_lock %}
            <svg class=\"icon-gray icon-small\" aria-hidden=\"true\">
              <title>{% trans %}Closed group{% endtrans %}</title>
              <use xlink:href=\"#icon-lock\"></use>
            </svg>
          {% elseif secret_group_shield %}
            <svg class=\"icon-gray icon-small\" aria-hidden=\"true\">
              <title>{% trans %}Secret group{% endtrans %}</title>
              <use xlink:href=\"#icon-shield\"></use>
            </svg>
          {% endif %}
          <a href=\"{{ url }}\" rel=\"bookmark\">{{ label }}</a>
        </h4>
        {{ title_suffix }}
      {% endblock %}

      {% block card_body %}
        <div class=\"teaser__content-line\">
        {% if group_members is not empty %}
          <div class=\"badge teaser__badge\">
            <span class=\"badge__container\">
              <svg class=\"badge__icon\">
                <title>{% trans %}Number of group members{% endtrans %}</title>
                <use xlink:href=\"#icon-group\"></use>
              </svg>
              <span class=\"badge__label\">
                <span> {% trans %}1 member {% plural group_members %} @count members{% endtrans %}</span>
              </span>
            </span>
            </div>
        {% endif %}
        </div>
        {% if content.field_group_location|render or content.field_group_address|render %}
          <div class=\"teaser__content-line\">
            <svg class=\"teaser__content-type-icon\" aria-hidden=\"true\">
              <title>{% trans %}Located at: {% endtrans %}</title>
              <use xlink:href=\"#icon-location\"></use>
            </svg>
            <span class=\"teaser__content-text\">
              <span class=\"sr-only\">{% trans %}located at: {% endtrans %} </span>
              {{ content.field_group_location }}
              {% if content.field_group_location|render is not empty and content.field_group_address|render is not empty %}
                <span class=\"sr-only\">, </span>
                <span aria-hidden=\"true\"> &bullet; </span>
              {% endif %}
              {{ content.field_group_address }}
            </span>
          </div>
        {% endif %}
      {% endblock %}
    </div>

    <div class=\"card__actionbar\">
      {% block card_actionbar %}
        {% if joined %}
          <span class=\"badge teaser__badge badge-default\">
            {% trans with {'context': 'Is a member'} %}You have joined{% endtrans %}
          </span>
        {% endif %}

        <a href=\"{{ url }}\" class=\"card__link\" title=\"{{ label }}\">
          {% trans %}Read more{% endtrans %}
          <span class=\"visually-hidden\">{% trans %}about {{ label }}{% endtrans %} </span>
        </a>

      {% endblock %}
    </div>

  </div>
</div>
", "themes/contrib/socialblue/templates/group/group--teaser--sky.html.twig", "/var/www/html/html/themes/contrib/socialblue/templates/group/group--teaser--sky.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("set" => 46, "block" => 56, "trans" => 64, "if" => 65);
        static $filters = array("escape" => 43, "render" => 49);
        static $functions = array("attach_library" => 43);

        try {
            $this->sandbox->checkSecurity(
                ['set', 'block', 'trans', 'if'],
                ['escape', 'render'],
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
