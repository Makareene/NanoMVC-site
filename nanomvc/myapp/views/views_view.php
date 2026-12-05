<h1>Views</h1>

<h2>What is a view?</h2>
<p>View files contain the final presentation elements of your content, such as HTML markup and styling. They are responsible for how your application appears to the user.</p>

<h2>Learning by example</h2>
<p>View files are stored in the <code>/myapp/views/</code> directory. Here's a basic structure:</p>
<pre><code>/myapp/
  /views/
    hello_view.php</code></pre>

<p><strong>hello_view.php</strong></p>
<pre><code>&lt;html&gt;
  &lt;head&gt;&lt;title&gt;Hello&lt;/title&gt;&lt;/head&gt;
  &lt;body&gt;
    Hello World.
  &lt;/body&gt;
&lt;/html&gt;</code></pre>

<p>To load this view from a controller:</p>
<pre><code>class Hello_Controller extends NanoMVC_Controller {

  public function index(): void {
    $this->view->display('hello');
  }

}</code></pre>

<p>Note: always omit the <code>.php</code> extension when specifying the view name.</p>

<p>Loading <code>http://localhost/index.php/hello</code> will display:</p>
<pre><code>&lt;html&gt;
  &lt;head&gt;&lt;title&gt;Hello&lt;/title&gt;&lt;/head&gt;
  &lt;body&gt;
    Hello World.
  &lt;/body&gt;
&lt;/html&gt;</code></pre>

<h2>Capturing View Output</h2>
<p>If you want to capture the view output instead of displaying it directly, use <code>$this->view->fetch()</code>:</p>
<pre><code>class Hello_Controller extends NanoMVC_Controller {

  public function index(): void {
    $output = $this->view->fetch('hello');
  }

}</code></pre>

<p>
If the view leaves nested buffers open, <code>fetch()</code> collects their output before returning the result.
It throws an exception if a nested buffer cannot be closed.
On failure, <code>fetch()</code> discards output from the buffers it can close and propagates the exception.
Cleanup only affects buffers opened during the call.
</p>

<h2>Assigning variables to the view</h2>
<p>To pass data to your views, use <code>assign()</code>. Here's how:</p>
<pre><code>class Hello_Controller extends NanoMVC_Controller {

  public function index(): void {
    $this->view->assign(&#8203;'title', 'Hello');
    $this->view->assign(&#8203;'body_text', 'Hello World.');
    $this->view->display(&#8203;'hello');
  }

}</code></pre>

<p><strong>hello_view.php</strong></p>
<pre><code>&lt;html&gt;
  &lt;head&gt;&lt;title&gt;&lt;?=$title?&gt;&lt;/title&gt;&lt;/head&gt;
  &lt;body&gt;
    &lt;?=$body_text?&gt;
  &lt;/body&gt;
&lt;/html&gt;</code></pre>

<p>This outputs the same result, but with content injected from the controller:</p>
<pre><code>&lt;html&gt;
  &lt;head&gt;&lt;title&gt;Hello&lt;/title&gt;&lt;/head&gt;
  &lt;body&gt;
    Hello World.
  &lt;/body&gt;
&lt;/html&gt;</code></pre>

<p>You can also assign data using an array:</p>
<pre><code>$data['title'] = 'Hello';
$data['body_text'] = 'Hello world.';
$this->view->assign($data);</code></pre>

<p>
A named variable can have the value <code>null</code>.
Bulk assignment also accepts objects, using the keys and values yielded by <code>foreach</code>.
All variables assigned with <code>assign()</code> are internally stored by the view object and extracted for use in all subsequently rendered views.
</p>

<p>If you want variables to apply only to a specific view, pass them as a second parameter to <code>display()</code>:</p>
<pre><code>$data['title'] = 'Hello';
$data['body_text'] = 'Hello world.';
$this->view->display(&#8203;'hello', $data);</code></pre>

<p>
Variables passed directly to <code>display()</code> or <code>fetch()</code> override variables previously assigned using <code>assign()</code>.
</p>

<p>
Using <code>this</code> as a view variable name throws an <code>InvalidArgumentException</code>, even when its value is <code>null</code>.
The view no longer receives a <code>$filename</code> variable automatically. If needed, pass it as view data.
The same applies to <code>$view_name</code> and <code>$view_vars</code>.
A variable named <code>$filepath</code> can also be passed as data; it does not change which view file is included.
</p>

<h2>Template Scope</h2>

<p>
Views are rendered in an isolated scope: inside a template <code>$this</code> is not available
and the <code>NanoMVC_View</code> class scope is not accessible. A template sees only the variables
passed to it (via <code>assign()</code> or the second argument of <code>display()</code>/<code>fetch()</code>)
and the standard PHP scope.
</p>

<p>
To render another view from inside a template, pass a helper as view data and use its
<code>view()</code> method — see <a href="/doc/usefullibraries">Useful Libraries</a>.
</p>

<p><strong>Note:</strong> This example uses static text for simplicity. In real applications, content should come from models, config files, or libraries. Avoid embedding content directly in controllers or models to maintain proper MVC architecture.</p>

<h2>Views in Nested Directories</h2>

<p>
Views may be organized into subdirectories:
</p>

<pre><code>/myapp/views/
  admin/
    reports/
      list_view.php</code></pre>

<p>
Use the path relative to the views directory, with <code>/</code> as the separator:
</p>

<pre><code>$this->view->display(&#8203;'admin/reports/list');
$html = $this->view->fetch(&#8203;'admin/reports/list');</code></pre>

<p>
Do not include <code>_view</code> or <code>.php</code> in the name.
NanoMVC lowercases the name, including directory names, when searching.
On case-sensitive filesystems, use lowercase directory and file names.
</p>

<p>
Invalid view names cause an exception. The following are not allowed:
</p>

<ul>
  <li>Empty names, absolute paths, backslashes, or null bytes</li>
  <li>The sequence <code>./</code> anywhere in the name, including <code>../</code></li>
  <li><code>..</code> as the entire name or as the final path component</li>
</ul>

<p>
Symbolic links inside a views directory are followed and may point outside that directory.
</p>

<h2>View Discovery</h2>

<p>
NanoMVC automatically locates view files using its view discovery system.
When calling:
</p>

<pre><code>$this->view->display(&#8203;'hello');</code></pre>

<p>
NanoMVC searches the configured view locations and automatically resolves the correct file. Neither the <code>.php</code> extension nor the <code>_view</code> suffix should be specified when calling <code>display()</code> or <code>fetch()</code>.
</p>

<p>
The search checks <code>myapp</code>, then <code>myfiles</code>, then <code>sysfiles</code>.
For direct lookup and wildcard searches, see <a href="/doc/instances">Finding Framework Files</a>.
</p>
