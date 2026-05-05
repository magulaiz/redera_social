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

/* themes/contrib/socialbase/templates/block/block--hero-call-to-action-block.html.twig */
class __TwigTemplate_bd467062f25c526cf85485e5e0893b9e extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'content' => [$this, 'block_content'],
        ];
        $this->sandbox = $this->env->getExtension(SandboxExtension::class);
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 48
        yield "
";
        // line 49
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->attachLibrary("socialbase/hero"), "html", null, true);
        yield "

";
        // line 52
        $context["classes"] = ["cover", "cover-with-canvas", ((        // line 55
($context["has_image"] ?? null)) ? ("cover-img") : (""))];
        // line 58
        yield "
";
        // line 59
        if (($context["has_image"] ?? null)) {
            // line 60
            yield "  <div";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["classes"] ?? null)], "method", false, false, true, 60), 60, $this->source), "html", null, true);
            yield " style=\"background-image: url(";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["image_url"] ?? null), 60, $this->source), "html", null, true);
            yield ")\">
";
        } else {
            // line 62
            yield "  <div";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["classes"] ?? null)], "method", false, false, true, 62), 62, $this->source), "html", null, true);
            yield ">
";
        }
        // line 64
        yield "
  ";
        // line 65
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["title_suffix"] ?? null), 65, $this->source), "html", null, true);
        yield "

  ";
        // line 67
        if (($context["content"] ?? null)) {
            // line 68
            yield "    <div class=\"cover-wrap\">
      <div class=\"hero-canvas\">
        ";
            // line 70
            yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
            // line 73
            yield "      </div>
    </div>
  ";
        }
        // line 76
        yield "
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["has_image", "attributes", "image_url", "title_suffix", "content"]);        return; yield '';
    }

    // line 70
    public function block_content($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 71
        yield "          ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["content"] ?? null), 71, $this->source), "html", null, true);
        yield "
        ";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "themes/contrib/socialbase/templates/block/block--hero-call-to-action-block.html.twig";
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
        return array (  104 => 71,  100 => 70,  92 => 76,  87 => 73,  85 => 70,  81 => 68,  79 => 67,  74 => 65,  71 => 64,  65 => 62,  57 => 60,  55 => 59,  52 => 58,  50 => 55,  49 => 52,  44 => 49,  41 => 48,);
    }

    public function getSourceContext()
    {
        return new Source("{#
/**
 * @file
 * Theme implementation to display a social hero block.
 *
 * Available variables:
 * - \$block->subject: Block title.
 * - \$content: Block content.
 * - \$block->module: Module that generated the block.
 * - \$block->delta: An ID for the block, unique within each module.
 * - \$block->region: The block region embedding the current block.
 * - \$classes: String of classes that can be used to style contextually through
 *   CSS. It can be manipulated through the variable \$classes_array from
 *   preprocess functions. The default values can be one or more of the
 *   following:
 *   - block: The current template type, i.e., \"theming hook\".
 *   - block-[module]: The module generating the block. For example, the user
 *     module is responsible for handling the default user navigation block. In
 *     that case the class would be 'block-user'.
 * - \$title_prefix (array): An array containing additional output populated by
 *   modules, intended to be displayed in front of the main title tag that
 *   appears in the template.
 * - \$title_suffix (array): An array containing additional output populated by
 *   modules, intended to be displayed after the main title tag that appears in
 *   the template.
 *
 * Helper variables:
 * - \$classes_array: Array of html class attribute values. It is flattened
 *   into a string within the variable \$classes.
 * - \$block_zebra: Outputs 'odd' and 'even' dependent on each block region.
 * - \$zebra: Same output as \$block_zebra but independent of any block region.
 * - \$block_id: Counter dependent on each block region.
 * - \$id: Same output as \$block_id but independent of any block region.
 * - \$is_front: Flags true when presented in the front page.
 * - \$logged_in: Flags true when the current user is a logged-in member.
 * - \$is_admin: Flags true when the current user is an administrator.
 * - \$block_html_id: A valid HTML ID and guaranteed unique.
 *
 * @see bootstrap_preprocess_block()
 * @see template_preprocess()
 * @see template_preprocess_block()
 * @see bootstrap_process_block()
 * @see template_process()
 *
 * @ingroup templates
 */
#}

{{ attach_library('socialbase/hero')}}

{%
set classes = [
  'cover',
  'cover-with-canvas',
  has_image ? 'cover-img',
  ]
%}

{% if has_image %}
  <div{{ attributes.addClass(classes) }} style=\"background-image: url({{ image_url }})\">
{% else %}
  <div{{ attributes.addClass(classes) }}>
{% endif %}

  {{ title_suffix }}

  {% if content %}
    <div class=\"cover-wrap\">
      <div class=\"hero-canvas\">
        {% block content %}
          {{ content }}
        {% endblock %}
      </div>
    </div>
  {% endif %}

</div>
", "themes/contrib/socialbase/templates/block/block--hero-call-to-action-block.html.twig", "/var/www/html/html/themes/contrib/socialbase/templates/block/block--hero-call-to-action-block.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("set" => 52, "if" => 59, "block" => 70);
        static $filters = array("escape" => 49);
        static $functions = array("attach_library" => 49);

        try {
            $this->sandbox->checkSecurity(
                ['set', 'if', 'block'],
                ['escape'],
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
