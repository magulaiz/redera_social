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

/* themes/contrib/socialblue/templates/group/group--statistic.html.twig */
class __TwigTemplate_0057c568c7c179bd6c9e05491500c656 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'group_statistics' => [$this, 'block_group_statistics'],
            'group_statistics_operations' => [$this, 'block_group_statistics_operations'],
            'group_statistics_footer' => [$this, 'block_group_statistics_footer'],
        ];
        $this->sandbox = $this->env->getExtension(SandboxExtension::class);
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 1
        yield from $this->unwrap()->yieldBlock('group_statistics', $context, $blocks);
        // line 19
        yield from $this->unwrap()->yieldBlock('group_statistics_operations', $context, $blocks);
        // line 22
        yield from $this->unwrap()->yieldBlock('group_statistics_footer', $context, $blocks);
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["group_members", "group_events", "group_events_label", "group_topics", "group_topics_label", "join", "about_url"]);        return; yield '';
    }

    // line 1
    public function block_group_statistics($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 2
        yield "  <div class=\"card__counter\">
    <ul>
      <li>
        <span class=\"card__counter-quantity\">";
        // line 5
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["group_members"] ?? null), 5, $this->source), "html", null, true);
        yield "</span>
        <span class=\"card__counter-text\">";
        // line 6
        echo \Drupal::translation()->formatPlural(abs(($context["group_members"] ?? null)), "member", "members", array());
        yield "</span>
      </li>
      <li>
        <span class=\"card__counter-quantity\">";
        // line 9
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["group_events"] ?? null), 9, $this->source), "html", null, true);
        yield "</span>
        <span class=\"card__counter-text\">";
        // line 10
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["group_events_label"] ?? null), 10, $this->source), "html", null, true);
        yield "</span>
      </li>
      <li>
        <span class=\"card__counter-quantity\">";
        // line 13
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["group_topics"] ?? null), 13, $this->source), "html", null, true);
        yield "</span>
        <span class=\"card__counter-text\">";
        // line 14
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["group_topics_label"] ?? null), 14, $this->source), "html", null, true);
        yield "</span>
      </li>
    </ul>
  </div>
";
        return; yield '';
    }

    // line 19
    public function block_group_statistics_operations($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 20
        yield "  ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["join"] ?? null), 20, $this->source), "html", null, true);
        yield "
";
        return; yield '';
    }

    // line 22
    public function block_group_statistics_footer($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 23
        yield "  <footer class=\"card__actionbar\">
    <a href=\"";
        // line 24
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["about_url"] ?? null), 24, $this->source), "html", null, true);
        yield "\" class=\"card__link\">
      ";
        // line 25
        echo t("See group information", array());
        // line 26
        yield "    </a>
  </footer>
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "themes/contrib/socialblue/templates/group/group--statistic.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  121 => 26,  119 => 25,  115 => 24,  112 => 23,  108 => 22,  100 => 20,  96 => 19,  86 => 14,  82 => 13,  76 => 10,  72 => 9,  66 => 6,  62 => 5,  57 => 2,  53 => 1,  47 => 22,  45 => 19,  43 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("{% block group_statistics %}
  <div class=\"card__counter\">
    <ul>
      <li>
        <span class=\"card__counter-quantity\">{{ group_members }}</span>
        <span class=\"card__counter-text\">{% trans %}member{% plural group_members %}members{% endtrans %}</span>
      </li>
      <li>
        <span class=\"card__counter-quantity\">{{ group_events }}</span>
        <span class=\"card__counter-text\">{{ group_events_label }}</span>
      </li>
      <li>
        <span class=\"card__counter-quantity\">{{ group_topics }}</span>
        <span class=\"card__counter-text\">{{ group_topics_label }}</span>
      </li>
    </ul>
  </div>
{% endblock %}
{% block group_statistics_operations %}
  {{ join }}
{% endblock %}
{% block group_statistics_footer %}
  <footer class=\"card__actionbar\">
    <a href=\"{{ about_url }}\" class=\"card__link\">
      {% trans %}See group information{% endtrans %}
    </a>
  </footer>
{% endblock %}
", "themes/contrib/socialblue/templates/group/group--statistic.html.twig", "/var/www/html/html/themes/contrib/socialblue/templates/group/group--statistic.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("block" => 1, "trans" => 6);
        static $filters = array("escape" => 5);
        static $functions = array();

        try {
            $this->sandbox->checkSecurity(
                ['block', 'trans'],
                ['escape'],
                [],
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
