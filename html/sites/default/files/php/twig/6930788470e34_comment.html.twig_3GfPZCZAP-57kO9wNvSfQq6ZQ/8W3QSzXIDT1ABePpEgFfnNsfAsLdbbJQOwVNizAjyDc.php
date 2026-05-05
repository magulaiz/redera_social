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

/* themes/contrib/socialbase/templates/comment/comment.html.twig */
class __TwigTemplate_71aa8594ed7bed9059e5d203dac1a322 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'comment_author' => [$this, 'block_comment_author'],
        ];
        $this->sandbox = $this->env->getExtension(SandboxExtension::class);
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 69
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->attachLibrary("socialbase/comment"), "html", null, true);
        yield "
";
        // line 71
        $context["classes"] = ["comment", "js-comment", ((        // line 74
($context["status"] ?? null)) ? (("comment-" . $this->sandbox->ensureToStringAllowed(($context["status"] ?? null), 74, $this->source))) : (""))];
        // line 77
        yield "
<article";
        // line 78
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["classes"] ?? null)], "method", false, false, true, 78), 78, $this->source), "html", null, true);
        yield ">
  <div class=\"comment__avatar\"> ";
        // line 79
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["author_picture"] ?? null), 79, $this->source), "html", null, true);
        yield " </div>

  <div class=\"comment__content\">
    ";
        // line 82
        yield from $this->unwrap()->yieldBlock('comment_author', $context, $blocks);
        // line 91
        yield "    <div class=\"comment__text iframe-container\"> ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["content"] ?? null), 91, $this->source), "html", null, true);
        yield " </div>
    ";
        // line 92
        if (($context["comment_attachments_count"] ?? null)) {
            // line 93
            yield "      <div class=\"btn-link\"> ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["comment_attachments_count"] ?? null), 93, $this->source), "html", null, true);
            yield " </div>
    ";
        }
        // line 95
        yield "  </div>
</article>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["status", "attributes", "author_picture", "content", "comment_attachments_count", "author", "submitted", "new_indicator_timestamp"]);        return; yield '';
    }

    // line 82
    public function block_comment_author($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 83
        yield "    <div class=\"comment__author\"> ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["author"] ?? null), 83, $this->source), "html", null, true);
        yield "
      <span class=\"comment__metadata\">&bullet; ";
        // line 84
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["submitted"] ?? null), 84, $this->source), "html", null, true);
        yield " </span>
      <mark class=\"badge badge-default badge--pill hidden\" data-comment-timestamp=\"";
        // line 85
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->sandbox->ensureToStringAllowed(($context["new_indicator_timestamp"] ?? null), 85, $this->source), "html", null, true);
        yield "\"></mark>
      ";
        // line 86
        if ((($context["status"] ?? null) == "unpublished")) {
            // line 87
            yield "        <span class=\"badge badge-default badge--pill\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t($this->sandbox->ensureToStringAllowed(($context["status"] ?? null), 87, $this->source)));
            yield "</span>
      ";
        }
        // line 89
        yield "    </div>
    ";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "themes/contrib/socialbase/templates/comment/comment.html.twig";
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
        return array (  109 => 89,  103 => 87,  101 => 86,  97 => 85,  93 => 84,  88 => 83,  84 => 82,  76 => 95,  70 => 93,  68 => 92,  63 => 91,  61 => 82,  55 => 79,  51 => 78,  48 => 77,  46 => 74,  45 => 71,  41 => 69,);
    }

    public function getSourceContext()
    {
        return new Source("{#
/**
 * @file
 * Default theme implementation for comments.
 *
 * Available variables:
 * - author: Comment author. Can be a link or plain text.
 * - content: The content-related items for the comment display. Use
 *   {{ content }} to print them all, or print a subset such as
 *   {{ content.field_example }}. Use the following code to temporarily suppress
 *   the printing of a given child element:
 *   @code
 *   {{ content|without('field_example') }}
 *   @endcode
 * - created: Formatted date and time for when the comment was created.
 *   Preprocess functions can reformat it by calling format_date() with the
 *   desired parameters on the 'comment.created' variable.
 * - changed: Formatted date and time for when the comment was last changed.
 *   Preprocess functions can reformat it by calling format_date() with the
 *   desired parameters on the 'comment.changed' variable.
 * - permalink: Comment permalink.
 * - submitted: Submission information created from author and created
 *   during template_preprocess_comment().
 * - user_picture: The comment author's profile picture.
 * - status: Comment status. Possible values are:
 *   unpublished, published, or preview.
 * - title: Comment title, linked to the comment.
 * - attributes: HTML attributes for the containing element.
 *   The attributes.class may contain one or more of the following classes:
 *   - comment: The current template type; for instance, 'theming hook'.
 *   - by-anonymous: Comment by an unregistered user.
 *   - by-{entity-type}-author: Comment by the author of the parent entity,
 *     eg. by-node-author.
 *   - preview: When previewing a new or edited comment.
 *   The following applies only to viewers who are registered users:
 *   - unpublished: An unpublished comment visible only to administrators.
 * - title_prefix: Additional output populated by modules, intended to be
 *   displayed in front of the main title tag that appears in the template.
 * - title_suffix: Additional output populated by modules, intended to be
 *   displayed after the main title tag that appears in the template.
 * - content_attributes: List of classes for the styling of the comment content.
 * - title_attributes: Same as attributes, except applied to the main title
 *   tag that appears in the template.
 * - threaded: A flag indicating whether the comments are threaded or not.
 *
 * These variables are provided to give context about the parent comment (if
 * any):
 * - comment_parent: Full parent comment entity (if any).
 * - parent_author: Equivalent to author for the parent comment.
 * - parent_created: Equivalent to created for the parent comment.
 * - parent_changed: Equivalent to changed for the parent comment.
 * - parent_title: Equivalent to title for the parent comment.
 * - parent_permalink: Equivalent to permalink for the parent comment.
 * - parent: A text string of parent comment submission information created from
 *   'parent_author' and 'parent_created' during template_preprocess_comment().
 *   This information is presented to help screen readers follow lengthy
 *   discussion threads. You can hide this from sighted users using the class
 *   visually-hidden.
 *
 * These two variables are provided for context:
 * - comment: Full comment object.
 * - entity: Entity the comments are attached to.
 *
 * @see template_preprocess_comment()
 *
 * @ingroup themeable
 */
#}
{{ attach_library('socialbase/comment')}}
{%
  set classes = [
    'comment',
    'js-comment',
    status ? 'comment-' ~ status,
  ]
%}

<article{{ attributes.addClass(classes) }}>
  <div class=\"comment__avatar\"> {{ author_picture }} </div>

  <div class=\"comment__content\">
    {% block comment_author %}
    <div class=\"comment__author\"> {{ author }}
      <span class=\"comment__metadata\">&bullet; {{ submitted }} </span>
      <mark class=\"badge badge-default badge--pill hidden\" data-comment-timestamp=\"{{ new_indicator_timestamp }}\"></mark>
      {% if (status == 'unpublished') %}
        <span class=\"badge badge-default badge--pill\">{{ status|trans }}</span>
      {% endif %}
    </div>
    {% endblock %}
    <div class=\"comment__text iframe-container\"> {{ content }} </div>
    {% if comment_attachments_count %}
      <div class=\"btn-link\"> {{ comment_attachments_count }} </div>
    {% endif %}
  </div>
</article>
", "themes/contrib/socialbase/templates/comment/comment.html.twig", "/var/www/html/html/themes/contrib/socialbase/templates/comment/comment.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = array("set" => 71, "block" => 82, "if" => 92);
        static $filters = array("escape" => 69, "trans" => 87);
        static $functions = array("attach_library" => 69);

        try {
            $this->sandbox->checkSecurity(
                ['set', 'block', 'if'],
                ['escape', 'trans'],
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
