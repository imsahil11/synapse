<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Article;
use App\Models\Badge;
use App\Models\Bookmark;
use App\Models\Comment;
use App\Models\Document;
use App\Models\Notification;
use App\Models\Question;
use App\Models\Subject;
use App\Models\Tag;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding demo data...');

        // ── 1. Users ──────────────────────────────────────────────────────────

        $admin = User::updateOrCreate(['email' => 'admin@synapse.dev'], [
            'name'       => 'Admin User',
            'username'   => 'admin',
            'password'   => Hash::make('password'),
            'bio'        => 'Synapse admin. Computer Science enthusiast.',
            'year'       => 'Faculty',
            'department' => 'Computer Science',
            'reputation' => 1200,
            'onboarded'  => true,
            'role'       => 'admin',
        ]);

        $priya = User::updateOrCreate(['email' => 'priya@synapse.dev'], [
            'name'       => 'Priya Singh',
            'username'   => 'priyasingh',
            'password'   => Hash::make('password'),
            'bio'        => '3rd year CSE @ IIT Delhi. Full-stack dev. Open source contributor. Love React and Laravel.',
            'year'       => '3rd',
            'department' => 'Computer Science',
            'reputation' => 840,
            'onboarded'  => true,
            'role'       => 'moderator',
        ]);

        $rahul = User::updateOrCreate(['email' => 'rahul@synapse.dev'], [
            'name'       => 'Rahul Verma',
            'username'   => 'rahulverma',
            'password'   => Hash::make('password'),
            'bio'        => '4th year ECE → CS convert. DSA grinder. Placed at Google. Sharing everything I learned.',
            'year'       => '4th',
            'department' => 'Electronics & CS',
            'reputation' => 620,
            'onboarded'  => true,
            'role'       => 'moderator',
        ]);

        $ankit = User::updateOrCreate(['email' => 'ankit@synapse.dev'], [
            'name'       => 'Ankit Sharma',
            'username'   => 'ankitsharma',
            'password'   => Hash::make('password'),
            'bio'        => 'ML researcher. 2nd year MS. TensorFlow, PyTorch. Writing about AI in plain English.',
            'year'       => '2nd',
            'department' => 'AI & Data Science',
            'reputation' => 390,
            'onboarded'  => true,
            'role'       => 'user',
        ]);

        $sneha = User::updateOrCreate(['email' => 'sneha@synapse.dev'], [
            'name'       => 'Sneha Patel',
            'username'   => 'snehapatel',
            'password'   => Hash::make('password'),
            'bio'        => '3rd year IT. Database nerd. Love SQL puzzles and distributed systems.',
            'year'       => '3rd',
            'department' => 'Information Technology',
            'reputation' => 510,
            'onboarded'  => true,
            'role'       => 'user',
        ]);

        $aditya = User::updateOrCreate(['email' => 'aditya@synapse.dev'], [
            'name'       => 'Aditya Kumar',
            'username'   => 'adityakumar',
            'password'   => Hash::make('password'),
            'bio'        => '2nd year CSE. OS and networking enthusiast. Trying to understand how computers really work.',
            'year'       => '2nd',
            'department' => 'Computer Science',
            'reputation' => 140,
            'onboarded'  => true,
            'role'       => 'user',
        ]);

        $this->command->info('  Users: 6 created');

        // ── 2. Subjects (already seeded, just load them) ──────────────────────

        $dsa   = Subject::where('code', 'DSA')->first();
        $web   = Subject::where('code', 'WEB')->first();
        $dbms  = Subject::where('code', 'DBMS')->first();
        $os    = Subject::where('code', 'OS')->first();
        $net   = Subject::where('code', 'NET')->first();
        $ml    = Subject::where('code', 'ML')->first();
        $sde   = Subject::where('code', 'SDE')->first();
        $plac  = Subject::where('code', 'PLAC')->first();

        // ── 3. Subject follows ────────────────────────────────────────────────

        $priya->subjects()->syncWithoutDetaching([$dsa->id, $web->id, $sde->id, $plac->id]);
        $rahul->subjects()->syncWithoutDetaching([$dsa->id, $sde->id, $plac->id]);
        $ankit->subjects()->syncWithoutDetaching([$ml->id, $dsa->id, $web->id]);
        $sneha->subjects()->syncWithoutDetaching([$dbms->id, $web->id, $net->id]);
        $aditya->subjects()->syncWithoutDetaching([$os->id, $net->id, $dsa->id]);
        $admin->subjects()->syncWithoutDetaching([$dsa->id, $web->id, $dbms->id, $os->id]);

        // ── 4. User follows ───────────────────────────────────────────────────

        $priya->following()->syncWithoutDetaching([$rahul->id, $ankit->id, $sneha->id]);
        $rahul->following()->syncWithoutDetaching([$priya->id, $aditya->id]);
        $ankit->following()->syncWithoutDetaching([$priya->id, $rahul->id, $sneha->id]);
        $sneha->following()->syncWithoutDetaching([$priya->id, $aditya->id]);
        $aditya->following()->syncWithoutDetaching([$rahul->id, $priya->id]);

        $this->command->info('  Follows: done');

        // ── 5. Tags ───────────────────────────────────────────────────────────

        $tags = collect([
            'Binary Search', 'Trees', 'Dynamic Programming', 'Graphs', 'Arrays',
            'React', 'Hooks', 'JavaScript', 'Laravel', 'REST API',
            'SQL', 'Normalization', 'Indexing', 'PostgreSQL',
            'Process Scheduling', 'Memory Management', 'Virtual Memory',
            'TCP/IP', 'OSI Model', 'HTTP',
            'Neural Networks', 'Gradient Descent', 'NLP', 'Python',
            'System Design', 'Interview Tips', 'Resume', 'Placement',
        ])->mapWithKeys(fn ($name) => [$name => Tag::firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name]
        )]);

        // ── 6. Articles ───────────────────────────────────────────────────────

        $a1 = Article::updateOrCreate(['slug' => 'binary-search-trees-visual-guide'], [
            'user_id'      => $rahul->id,
            'subject_id'   => $dsa->id,
            'title'        => 'Binary Search Trees — A Visual Guide',
            'slug'         => 'binary-search-trees-visual-guide',
            'excerpt'      => 'Everything you need to know about BSTs: insertion, deletion, traversal, and balancing — explained with diagrams.',
            'content'      => '<h2>What is a Binary Search Tree?</h2><p>A Binary Search Tree (BST) is a rooted binary tree where every node follows one rule: <strong>all values in the left subtree are smaller, all values in the right subtree are larger</strong>.</p><p>This property makes BSTs extremely powerful for searching — at every node, you eliminate half the remaining tree.</p><h2>Insertion</h2><p>Inserting a value follows the BST property recursively. Start at the root, go left if the value is smaller, go right if larger. Insert at the first <code>null</code> spot you find.</p><pre><code class="language-python">def insert(root, val):
    if root is None:
        return TreeNode(val)
    if val < root.val:
        root.left = insert(root.left, val)
    else:
        root.right = insert(root.right, val)
    return root</code></pre><h2>Time Complexities</h2><p>For a balanced BST, search/insert/delete are all <strong>O(log n)</strong>. In the worst case (sorted input — degenerates to a linked list), they become O(n).</p><h2>Traversals</h2><p><strong>Inorder (Left → Root → Right)</strong> gives you sorted output — very useful for problems that need elements in ascending order.</p><p><strong>Preorder (Root → Left → Right)</strong> is used to serialize/copy a tree.</p><p><strong>Postorder (Left → Right → Root)</strong> is used to delete a tree or evaluate expressions.</p><h2>Deletion — The Tricky Part</h2><p>Three cases: deleting a leaf (easy — just remove), deleting a node with one child (replace with child), deleting a node with two children (replace with inorder successor then delete the successor).</p><h2>When to Use BST?</h2><p>Use BSTs when you need sorted data with fast insert/delete. For guaranteed O(log n), use self-balancing variants like AVL trees or Red-Black trees (Java\'s TreeMap uses Red-Black).</p>',
            'status'       => 'published',
            'views'        => 412,
            'vote_count'   => 34,
            'read_time'    => 6,
            'published_at' => now()->subDays(12),
        ]);
        $a1->tags()->syncWithoutDetaching([$tags['Trees']->id, $tags['Binary Search']->id, $tags['Dynamic Programming']->id]);

        $a2 = Article::updateOrCreate(['slug' => 'react-hooks-deep-dive'], [
            'user_id'      => $priya->id,
            'subject_id'   => $web->id,
            'title'        => 'React Hooks Deep Dive: useCallback, useMemo, and useRef',
            'slug'         => 'react-hooks-deep-dive',
            'excerpt'      => 'A practical guide to React\'s optimization hooks — when they actually help and when they just add complexity.',
            'content'      => '<h2>The Golden Rule</h2><p>Before reaching for <code>useCallback</code> or <code>useMemo</code>, ask yourself: is this actually slow? Most React apps have zero performance issues that these hooks would fix.</p><h2>useCallback</h2><p><code>useCallback</code> memoizes a function reference — it returns the same function object between renders unless dependencies change.</p><pre><code class="language-jsx">// Without useCallback — new function created every render
const handleClick = () => doSomething(id);

// With useCallback — same reference if id hasn\'t changed
const handleClick = useCallback(() => doSomething(id), [id]);</code></pre><p>This matters when passing callbacks to <code>React.memo</code> child components — a new function reference causes unnecessary re-renders.</p><h2>useMemo</h2><p><code>useMemo</code> memoizes a computed value — useful for expensive calculations you don\'t want to rerun on every render.</p><pre><code class="language-jsx">const sortedList = useMemo(
  () => [...items].sort((a, b) => a.name.localeCompare(b.name)),
  [items]
);</code></pre><h2>useRef</h2><p>Two uses: hold a DOM reference, or store a mutable value that persists across renders without causing re-renders.</p><pre><code class="language-jsx">// DOM ref
const inputRef = useRef(null);
inputRef.current.focus();

// Mutable value — doesn\'t trigger re-render on change
const countRef = useRef(0);
countRef.current++;</code></pre><h2>When NOT to Use These Hooks</h2><p>If the child component is not wrapped in <code>React.memo</code>, useCallback does nothing. If the computation is trivial (under 1ms), useMemo adds more overhead than it saves.</p><p>Profile first. Optimize second.</p>',
            'status'       => 'published',
            'views'        => 867,
            'vote_count'   => 58,
            'read_time'    => 7,
            'published_at' => now()->subDays(8),
        ]);
        $a2->tags()->syncWithoutDetaching([$tags['React']->id, $tags['Hooks']->id, $tags['JavaScript']->id]);

        $a3 = Article::updateOrCreate(['slug' => 'database-normalization-1nf-to-bcnf'], [
            'user_id'      => $sneha->id,
            'subject_id'   => $dbms->id,
            'title'        => 'Database Normalization: 1NF to BCNF — With Real Examples',
            'slug'         => 'database-normalization-1nf-to-bcnf',
            'excerpt'      => 'Comprehensive notes on all normal forms with relatable examples and past-paper style questions.',
            'content'      => '<h2>Why Normalize?</h2><p>Un-normalized tables lead to three types of anomalies: <strong>insertion</strong> (can\'t add data without unrelated data), <strong>deletion</strong> (deleting a row loses other information), and <strong>update</strong> (changing one fact requires updating many rows).</p><h2>First Normal Form (1NF)</h2><p>A table is in 1NF if: every column has atomic (single) values, every row is unique, and columns don\'t repeat groups.</p><p><strong>Violation example:</strong> storing multiple phone numbers in one column like "9876543210, 9123456789".</p><h2>Second Normal Form (2NF)</h2><p>Must be in 1NF AND every non-key attribute must depend on the <em>whole</em> primary key (no partial dependency).</p><p>This only matters when the primary key is composite (multiple columns).</p><h2>Third Normal Form (3NF)</h2><p>Must be in 2NF AND no non-key attribute should depend on another non-key attribute (no transitive dependency).</p><p><strong>Example violation:</strong> Table has columns (StudentID, ZipCode, City). City depends on ZipCode, not on StudentID. Fix: split into two tables.</p><h2>BCNF (Boyce-Codd Normal Form)</h2><p>Stricter version of 3NF: for every functional dependency X → Y, X must be a superkey. Most tables in 3NF are already in BCNF.</p><h2>Quick Summary Table</h2><p>1NF: No repeating groups. 2NF: No partial dependencies. 3NF: No transitive dependencies. BCNF: Every determinant is a superkey.</p>',
            'status'       => 'published',
            'views'        => 634,
            'vote_count'   => 41,
            'read_time'    => 8,
            'published_at' => now()->subDays(5),
        ]);
        $a3->tags()->syncWithoutDetaching([$tags['SQL']->id, $tags['Normalization']->id, $tags['PostgreSQL']->id]);

        $a4 = Article::updateOrCreate(['slug' => 'process-scheduling-algorithms'], [
            'user_id'      => $aditya->id,
            'subject_id'   => $os->id,
            'title'        => 'CPU Scheduling Algorithms — FCFS, SJF, Round Robin Compared',
            'slug'         => 'process-scheduling-algorithms',
            'excerpt'      => 'A comparison of the most important CPU scheduling algorithms with worked examples and Gantt charts.',
            'content'      => '<h2>Why Do We Need Scheduling?</h2><p>Multiple processes compete for the CPU. The OS scheduler decides which process runs next. The goal: maximize CPU utilization and throughput while minimizing waiting time and response time.</p><h2>FCFS — First Come First Served</h2><p>Simplest algorithm — processes run in arrival order. Problem: the <strong>convoy effect</strong> — one long process can starve all others behind it.</p><h2>SJF — Shortest Job First</h2><p>Run the process with the shortest burst time next. Optimal for minimizing average waiting time. Problem: <strong>starvation</strong> — long processes may never run if short ones keep arriving. Also requires knowing burst time in advance (hard in practice).</p><h2>Round Robin</h2><p>Each process gets a fixed time quantum (e.g., 20ms) in rotation. Fair and starvation-free. Performance depends heavily on the quantum size — too small means lots of context-switching overhead, too large degenerates to FCFS.</p><h2>Priority Scheduling</h2><p>Each process gets a priority number; highest priority runs first. Can be preemptive or non-preemptive. Problem: starvation — fix with <strong>aging</strong> (gradually increase priority of waiting processes).</p><h2>MLFQ — Multi-Level Feedback Queue</h2><p>Used in real OSes (Linux, Windows). Multiple queues with different priorities and quantum sizes. New processes start at highest priority, get demoted if they use their full quantum. Approximates SJF without needing to know burst time.</p>',
            'status'       => 'published',
            'views'        => 289,
            'vote_count'   => 22,
            'read_time'    => 5,
            'published_at' => now()->subDays(3),
        ]);
        $a4->tags()->syncWithoutDetaching([$tags['Process Scheduling']->id, $tags['Memory Management']->id]);

        $a5 = Article::updateOrCreate(['slug' => 'neural-networks-from-scratch-python'], [
            'user_id'      => $ankit->id,
            'subject_id'   => $ml->id,
            'title'        => 'Building a Neural Network from Scratch in Python',
            'slug'         => 'neural-networks-from-scratch-python',
            'excerpt'      => 'No PyTorch, no TensorFlow. Just NumPy and math. Understand backpropagation by implementing it yourself.',
            'content'      => '<h2>Why Build From Scratch?</h2><p>Using a framework is fine for production. But to truly understand what\'s happening during training — what a gradient is, why we multiply by the learning rate, what the chain rule does — you need to build it yourself at least once.</p><h2>The Basic Structure</h2><p>A neural network is just a series of matrix multiplications with non-linear activations in between. Each layer computes: <code>output = activation(W @ input + b)</code></p><pre><code class="language-python">import numpy as np

def sigmoid(x):
    return 1 / (1 + np.exp(-x))

def sigmoid_derivative(x):
    return x * (1 - x)

# Initialize weights randomly
W1 = np.random.randn(4, 2) * 0.01
b1 = np.zeros((4, 1))
W2 = np.random.randn(1, 4) * 0.01
b2 = np.zeros((1, 1))</code></pre><h2>Forward Pass</h2><p>Compute layer outputs one by one, storing intermediate values for backprop.</p><pre><code class="language-python">def forward(X, W1, b1, W2, b2):
    Z1 = W1 @ X + b1
    A1 = sigmoid(Z1)
    Z2 = W2 @ A1 + b2
    A2 = sigmoid(Z2)
    return A1, A2</code></pre><h2>Backpropagation</h2><p>Compute gradients using the chain rule, working backwards from the loss to each weight.</p><p>The loss gradient flows backward, getting multiplied by the local gradient at each layer. This is the chain rule in action.</p><h2>Training Loop</h2><p>Repeat: forward pass → compute loss → backprop → update weights. With a good learning rate and enough epochs, the loss decreases.</p>',
            'status'       => 'published',
            'views'        => 723,
            'vote_count'   => 67,
            'read_time'    => 10,
            'published_at' => now()->subDays(6),
        ]);
        $a5->tags()->syncWithoutDetaching([$tags['Neural Networks']->id, $tags['Python']->id, $tags['Gradient Descent']->id]);

        $a6 = Article::updateOrCreate(['slug' => 'getting-first-sde-internship'], [
            'user_id'      => $priya->id,
            'subject_id'   => $plac->id,
            'title'        => 'How I Got My First SDE Internship — Mistakes, Lessons & What Actually Worked',
            'slug'         => 'getting-first-sde-internship',
            'excerpt'      => 'My honest account of the internship hunt — rejected 14 times, accepted by 2. Here\'s everything I did wrong and right.',
            'content'      => '<h2>The Reality Check</h2><p>I applied to 27 companies in my 2nd year. Got 2 OAs, bombed both. Applied to 31 in 3rd year. Got 18 OAs, 6 interviews, 2 offers. The delta? I spent 4 months seriously preparing.</p><h2>What I Did in Year 2 (Wrong Approach)</h2><p>Watched YouTube tutorials. Did 20 LeetCode problems. Put "proficient in React" on my resume after building one todo app. Applied to Google, Microsoft, Amazon first.</p><h2>What I Did in Year 3 (What Worked)</h2><p>Solved 250+ LeetCode problems systematically (Easy → Medium → Hard per topic). Built 2 real projects people actually used. Contributed to open source. Started with smaller companies to practice interviewing.</p><h2>DSA Preparation Strategy</h2><p>Topic-by-topic: Arrays → Strings → HashMaps → Two Pointers → Sliding Window → Trees → Graphs → DP. Don\'t mix topics randomly. Do 15-20 problems per topic before moving on.</p><h2>The Resume</h2><p>One page. Quantify everything. "Built a chat app" → "Built a real-time chat app serving 200+ daily active users with <5ms message latency." Projects > Courses. GPA matters less than you think at most companies.</p><h2>Behavioural Interviews</h2><p>Prepare STAR format stories. Have 5-6 good stories that cover: challenge overcome, conflict resolved, failure learned from, leadership shown, impact made. The same story can answer multiple questions.</p>',
            'status'       => 'published',
            'views'        => 1243,
            'vote_count'   => 89,
            'read_time'    => 9,
            'published_at' => now()->subDays(2),
        ]);
        $a6->tags()->syncWithoutDetaching([$tags['Interview Tips']->id, $tags['Placement']->id, $tags['Resume']->id]);

        // one draft article to demonstrate the drafts feature
        $aDraft = Article::updateOrCreate(['slug' => 'graph-algorithms-bfs-dfs-draft'], [
            'user_id'      => $rahul->id,
            'subject_id'   => $dsa->id,
            'title'        => 'Graph Algorithms: BFS vs DFS — Which to Use When?',
            'slug'         => 'graph-algorithms-bfs-dfs-draft',
            'excerpt'      => 'A deep dive into graph traversal — BFS for shortest paths, DFS for topological sort and cycle detection.',
            'content'      => '<p>Work in progress...</p>',
            'status'       => 'draft',
            'views'        => 0,
            'vote_count'   => 0,
            'read_time'    => 8,
        ]);

        $this->command->info('  Articles: 6 published + 1 draft');

        // ── 7. Questions ──────────────────────────────────────────────────────

        $q1 = Question::updateOrCreate(
            ['title' => "What is the time complexity of Floyd's heapify algorithm?"],
            [
                'user_id'    => $aditya->id,
                'subject_id' => $dsa->id,
                'title'      => "What is the time complexity of Floyd's heapify algorithm?",
                'body'       => "I know inserting elements one by one into a heap is O(n log n), but I've read that Floyd's build-heap is O(n). I can't wrap my head around the math — if each heapify call is O(log n) and we call it n/2 times, shouldn't it be O(n log n)?",
                'views'      => 234,
                'vote_count' => 18,
                'is_answered'=> true,
            ]
        );
        $q1->tags()->syncWithoutDetaching([$tags['Arrays']->id, $tags['Dynamic Programming']->id]);

        $q2 = Question::updateOrCreate(
            ['title' => 'When should I use useEffect cleanup in React?'],
            [
                'user_id'    => $ankit->id,
                'subject_id' => $web->id,
                'title'      => 'When should I use useEffect cleanup in React?',
                'body'       => "I keep seeing return () => {} inside useEffect. When is this actually necessary? I've been skipping it and haven't noticed any bugs, but I feel like I'm missing something important.",
                'views'      => 178,
                'vote_count' => 14,
                'is_answered'=> true,
            ]
        );
        $q2->tags()->syncWithoutDetaching([$tags['React']->id, $tags['Hooks']->id, $tags['JavaScript']->id]);

        $q3 = Question::updateOrCreate(
            ['title' => 'INNER JOIN vs WHERE clause — is there a performance difference?'],
            [
                'user_id'    => $aditya->id,
                'subject_id' => $dbms->id,
                'title'      => 'INNER JOIN vs WHERE clause — is there a performance difference?',
                'body'       => "Can someone clarify the difference between:\n\nSELECT * FROM A, B WHERE A.id = B.a_id\n\nand\n\nSELECT * FROM A INNER JOIN B ON A.id = B.a_id\n\nI know they return the same result, but is one faster? Which should I prefer and why?",
                'views'      => 312,
                'vote_count' => 27,
                'is_answered'=> true,
            ]
        );
        $q3->tags()->syncWithoutDetaching([$tags['SQL']->id, $tags['PostgreSQL']->id]);

        $q4 = Question::updateOrCreate(
            ['title' => 'How does virtual memory actually work — what happens on a page fault?'],
            [
                'user_id'    => $ankit->id,
                'subject_id' => $os->id,
                'title'      => 'How does virtual memory actually work — what happens on a page fault?',
                'body'       => "I understand the concept at a high level (every process gets its own address space), but can someone walk me through exactly what happens when a process accesses an address that isn't in physical memory? Who handles it, what's the sequence of events?",
                'views'      => 156,
                'vote_count' => 12,
                'is_answered'=> false,
            ]
        );
        $q4->tags()->syncWithoutDetaching([$tags['Virtual Memory']->id, $tags['Memory Management']->id]);

        $q5 = Question::updateOrCreate(
            ['title' => 'TCP vs UDP — how do I decide which to use for my app?'],
            [
                'user_id'    => $sneha->id,
                'subject_id' => $net->id,
                'title'      => 'TCP vs UDP — how do I decide which to use for my app?',
                'body'       => "I'm building a multiplayer game and everyone says to use UDP, but I don't fully understand why. Can someone explain the actual trade-offs? What would break if I used TCP for a real-time game?",
                'views'      => 445,
                'vote_count' => 33,
                'is_answered'=> true,
            ]
        );
        $q5->tags()->syncWithoutDetaching([$tags['TCP/IP']->id, $tags['OSI Model']->id, $tags['HTTP']->id]);

        $q6 = Question::updateOrCreate(
            ['title' => 'What is gradient descent and why do we need it?'],
            [
                'user_id'    => $aditya->id,
                'subject_id' => $ml->id,
                'title'      => 'What is gradient descent and why do we need it?',
                'body'       => "I'm new to ML. Every tutorial mentions gradient descent but I don't understand why we need it. Why can't we just solve for the optimal weights mathematically (like in linear regression with the normal equation)?",
                'views'      => 289,
                'vote_count' => 21,
                'is_answered'=> false,
            ]
        );
        $q6->tags()->syncWithoutDetaching([$tags['Gradient Descent']->id, $tags['Neural Networks']->id, $tags['Python']->id]);

        $q7 = Question::updateOrCreate(
            ['title' => 'How do I approach system design interviews if I have no real industry experience?'],
            [
                'user_id'    => $ankit->id,
                'subject_id' => $sde->id,
                'title'      => 'How do I approach system design interviews if I have no real industry experience?',
                'body'       => "I'm a 3rd year student preparing for placements. Most system design resources assume you've built large-scale systems before. Where do I start as someone who has only built college projects? Are interviewers lenient for freshers?",
                'views'      => 678,
                'vote_count' => 45,
                'is_answered'=> true,
            ]
        );
        $q7->tags()->syncWithoutDetaching([$tags['System Design']->id, $tags['Interview Tips']->id, $tags['Placement']->id]);

        $this->command->info('  Questions: 7 created');

        // ── 8. Answers ────────────────────────────────────────────────────────

        // q1: heapify complexity
        $ans1a = Answer::updateOrCreate(
            ['question_id' => $q1->id, 'user_id' => $rahul->id],
            [
                'content'     => "Great question — this trips up a lot of people. The key insight is that nodes at different levels do different amounts of work.\n\nIn Floyd's build-heap, heapify is called on each non-leaf node. The work done by heapify at a node is proportional to the height of that node, NOT log n.\n\nMost nodes are near the bottom of the tree and have small height. Only a few nodes at the top have large height. When you sum it all up:\n\nT(n) = Σ (number of nodes at height h) × O(h)\n     = Σ (n/2^(h+1)) × O(h)\n\nThis geometric series converges to O(n). The math works out because there are exponentially fewer nodes at higher levels.\n\nContrast with inserting one-by-one: each insertion bubbles up to the root (height = log n), and you do this n times → O(n log n).",
                'vote_count'  => 24,
                'is_accepted' => true,
            ]
        );

        $ans1b = Answer::updateOrCreate(
            ['question_id' => $q1->id, 'user_id' => $priya->id],
            [
                'content'     => "To add to Rahul's answer — a simpler way to think about it:\n\nHalf the nodes are leaves (height 0) → 0 work each\nA quarter are at height 1 → O(1) each\nAn eighth at height 2 → O(2) each\n...\nOnly 1 node at height log n → O(log n)\n\nTotal ≈ n/2 × 0 + n/4 × 1 + n/8 × 2 + ... = O(n)\n\nThe telescoping sum evaluates to 2n, so it's O(n). This is why build-heap is used instead of repeated insertion when you want to heapify an existing array.",
                'vote_count'  => 11,
                'is_accepted' => false,
            ]
        );

        // mark q1's accepted answer
        $q1->update(['accepted_answer_id' => $ans1a->id, 'is_answered' => true]);

        // q2: useEffect cleanup
        $ans2a = Answer::updateOrCreate(
            ['question_id' => $q2->id, 'user_id' => $priya->id],
            [
                'content'     => "The cleanup function prevents memory leaks and stale state bugs. You need it when your effect sets up something that persists after the component unmounts.\n\nCommon cases where you MUST clean up:\n\n1. **Subscriptions** — event listeners, WebSocket connections, observables\n```js\nuseEffect(() => {\n  const handler = (e) => setKey(e.key);\n  window.addEventListener('keydown', handler);\n  return () => window.removeEventListener('keydown', handler); // cleanup\n}, []);\n```\n\n2. **Timers** — setTimeout, setInterval\n```js\nuseEffect(() => {\n  const id = setInterval(() => setCount(c => c+1), 1000);\n  return () => clearInterval(id);\n}, []);\n```\n\n3. **Fetch requests** — to avoid setting state after unmount\n```js\nuseEffect(() => {\n  let cancelled = false;\n  fetch('/api/data').then(r => r.json()).then(data => {\n    if (!cancelled) setData(data);\n  });\n  return () => { cancelled = true; };\n}, []);\n```\n\nYou get away without cleanup when your effect just runs a one-time calculation or sets a value synchronously — there's nothing to undo.",
                'vote_count'  => 19,
                'is_accepted' => true,
            ]
        );

        $q2->update(['accepted_answer_id' => $ans2a->id, 'is_answered' => true]);

        // q3: join vs where
        $ans3a = Answer::updateOrCreate(
            ['question_id' => $q3->id, 'user_id' => $sneha->id],
            [
                'content'     => "Semantically they're identical — any modern SQL optimizer will produce the same execution plan for both. There is no performance difference.\n\nBut always prefer explicit JOIN syntax:\n\n1. **Readability** — with many tables, WHERE conditions become a mix of join conditions and actual filters, which is hard to read. INNER JOIN keeps join logic separate.\n\n2. **LEFT JOIN** — the implicit syntax can't express outer joins cleanly. Once you start using LEFT/RIGHT JOIN you'll use explicit syntax for consistency everywhere.\n\n3. **Accidental cross joins** — if you forget the WHERE condition in the implicit syntax, you silently get a cartesian product (n×m rows). With INNER JOIN the ON clause is mandatory.\n\n4. **SQL standard** — explicit JOIN syntax (from SQL-92) is the standard. The implicit comma-join is older style.\n\nShort answer: same performance, but use INNER JOIN ON syntax always.",
                'vote_count'  => 31,
                'is_accepted' => true,
            ]
        );

        $ans3b = Answer::updateOrCreate(
            ['question_id' => $q3->id, 'user_id' => $ankit->id],
            [
                'content'     => "Adding to Sneha's answer — you can verify this yourself. Run EXPLAIN on both queries in PostgreSQL and you'll see identical execution plans. The parser rewrites implicit joins to explicit ones before optimization even starts.",
                'vote_count'  => 8,
                'is_accepted' => false,
            ]
        );

        $q3->update(['accepted_answer_id' => $ans3a->id, 'is_answered' => true]);

        // q5: tcp vs udp
        $ans5a = Answer::updateOrCreate(
            ['question_id' => $q5->id, 'user_id' => $aditya->id],
            [
                'content'     => "For a real-time multiplayer game, UDP is almost always the right choice. Here's why TCP would hurt you:\n\n**TCP's problem: head-of-line blocking**\nTCP guarantees ordered delivery. If packet 5 is lost, TCP won't deliver packets 6, 7, 8 even if they arrived. Your game stalls waiting for a retransmit.\n\nFor a game, getting a slightly old position update is fine. Getting a 200ms stall waiting for a retransmit is terrible.\n\n**What UDP gives you:**\n- No connection overhead\n- No retransmit stalls\n- You control what gets resent and what gets dropped\n- Typically 20-50ms lower latency under packet loss\n\n**What you handle yourself with UDP:**\n- Reliability for important events (player death, item pickup) — you implement a lightweight ACK system\n- Ordering — you add sequence numbers and drop out-of-order packets\n- Security — you validate packet source\n\n**When TCP is fine for games:** turn-based games, card games, strategy games where latency doesn't matter. For first-person shooters, racing games, sports games — UDP.\n\nFor reference: Fortnite, Valorant, CS2, FIFA all use UDP with a custom reliability layer on top.",
                'vote_count'  => 38,
                'is_accepted' => true,
            ]
        );

        $q5->update(['accepted_answer_id' => $ans5a->id, 'is_answered' => true]);

        // q7: system design for freshers
        $ans7a = Answer::updateOrCreate(
            ['question_id' => $q7->id, 'user_id' => $rahul->id],
            [
                'content'     => "Placed at Google last year, went through this exact situation. Here's the honest answer:\n\n**Yes, interviewers are lenient for freshers — but only to a degree.** They don't expect you to have built Twitter. They expect you to think systematically.\n\n**The framework that works:**\n\n1. **Clarify requirements** (5 mins) — functional vs non-functional, scale, who are the users\n2. **Back-of-envelope estimation** — how many users, requests/sec, storage needed\n3. **High-level design** — draw the main components (client → API gateway → services → DB)\n4. **Deep dive** — go deeper on the interesting parts (database schema, caching, handling failures)\n5. **Trade-offs** — what did you choose and why, what are the downsides\n\n**Resources that helped me:**\n- System Design Primer (GitHub) — free and comprehensive\n- Grokking System Design — start here if you're new\n- Read engineering blogs: Netflix, Uber, Airbnb explain their actual systems\n\n**Practice these 10 systems:** URL shortener, chat app, news feed, ride-sharing, video streaming, rate limiter, search autocomplete, notification service, file storage (Dropbox), web crawler.\n\n**The thing that helps most:** explain your reasoning out loud. Even a wrong answer with good reasoning beats a right answer that appears from nowhere.",
                'vote_count'  => 52,
                'is_accepted' => true,
            ]
        );

        $q7->update(['accepted_answer_id' => $ans7a->id, 'is_answered' => true]);

        $this->command->info('  Answers: created');

        // ── 9. Documents ──────────────────────────────────────────────────────

        $doc1 = Document::updateOrCreate(['cloudinary_public_id' => 'demo/dsa-cheatsheet'], [
            'user_id'              => $rahul->id,
            'subject_id'           => $dsa->id,
            'title'                => 'Complete DSA Cheat Sheet — Interview Ready',
            'description'          => 'All major data structures and algorithms on 4 pages: time complexities, key operations, when to use each. Perfect for last-minute revision.',
            'file_url'             => 'https://www.w3.org/WAI/WCAG21/Techniques/pdf/PDF1.pdf',
            'cloudinary_public_id' => 'demo/dsa-cheatsheet',
            'file_type'            => 'pdf',
            'file_size'            => 1048576,
            'downloads'            => 342,
            'vote_count'           => 28,
        ]);
        $doc1->tags()->syncWithoutDetaching([$tags['Arrays']->id, $tags['Trees']->id, $tags['Graphs']->id]);

        $doc2 = Document::updateOrCreate(['cloudinary_public_id' => 'demo/dbms-notes-unit3'], [
            'user_id'              => $sneha->id,
            'subject_id'           => $dbms->id,
            'title'                => 'DBMS Unit 3 — Normalization Notes (1NF to BCNF)',
            'description'          => 'Handwritten-style notes with examples for all normal forms. Includes university past paper questions with solutions.',
            'file_url'             => 'https://www.w3.org/WAI/WCAG21/Techniques/pdf/PDF1.pdf',
            'cloudinary_public_id' => 'demo/dbms-notes-unit3',
            'file_type'            => 'pdf',
            'file_size'            => 2097152,
            'downloads'            => 218,
            'vote_count'           => 19,
        ]);
        $doc2->tags()->syncWithoutDetaching([$tags['Normalization']->id, $tags['SQL']->id]);

        $doc3 = Document::updateOrCreate(['cloudinary_public_id' => 'demo/os-scheduling-slides'], [
            'user_id'              => $aditya->id,
            'subject_id'           => $os->id,
            'title'                => 'OS Scheduling Algorithms — Lecture Slides',
            'description'          => 'Clean slides covering FCFS, SJF, Round Robin, Priority and MLFQ with Gantt chart examples for each.',
            'file_url'             => 'https://www.w3.org/WAI/WCAG21/Techniques/pdf/PDF1.pdf',
            'cloudinary_public_id' => 'demo/os-scheduling-slides',
            'file_type'            => 'pdf',
            'file_size'            => 3145728,
            'downloads'            => 156,
            'vote_count'           => 14,
        ]);
        $doc3->tags()->syncWithoutDetaching([$tags['Process Scheduling']->id]);

        $doc4 = Document::updateOrCreate(['cloudinary_public_id' => 'demo/react-hooks-reference'], [
            'user_id'              => $priya->id,
            'subject_id'           => $web->id,
            'title'                => 'React Hooks Quick Reference Card',
            'description'          => 'All React hooks on one page — useState, useEffect, useCallback, useMemo, useRef, useContext, useReducer. When to use, gotchas, examples.',
            'file_url'             => 'https://www.w3.org/WAI/WCAG21/Techniques/pdf/PDF1.pdf',
            'cloudinary_public_id' => 'demo/react-hooks-reference',
            'file_type'            => 'pdf',
            'file_size'            => 524288,
            'downloads'            => 287,
            'vote_count'           => 23,
        ]);
        $doc4->tags()->syncWithoutDetaching([$tags['React']->id, $tags['Hooks']->id, $tags['JavaScript']->id]);

        $this->command->info('  Documents: 4 created');

        // ── 10. Comments ──────────────────────────────────────────────────────

        Comment::firstOrCreate(
            ['user_id' => $ankit->id, 'commentable_type' => Article::class, 'commentable_id' => $a1->id, 'parent_id' => null],
            ['content' => 'This is exactly what I needed before my placement interviews. The deletion section is especially clear — I always mixed up the three cases.']
        );

        Comment::firstOrCreate(
            ['user_id' => $sneha->id, 'commentable_type' => Article::class, 'commentable_id' => $a1->id, 'parent_id' => null],
            ['content' => 'Would love a follow-up on AVL trees and rotations! The balancing part is where most of us get lost.']
        );

        Comment::firstOrCreate(
            ['user_id' => $aditya->id, 'commentable_type' => Article::class, 'commentable_id' => $a2->id, 'parent_id' => null],
            ['content' => 'Finally an article that says "profile first, optimize second." Every other resource just says to wrap everything in useCallback.']
        );

        Comment::firstOrCreate(
            ['user_id' => $rahul->id, 'commentable_type' => Article::class, 'commentable_id' => $a6->id, 'parent_id' => null],
            ['content' => 'The part about quantifying project impact on your resume is gold. I changed "built a web app" to a proper metric-based description and my callback rate jumped significantly.']
        );

        Comment::firstOrCreate(
            ['user_id' => $priya->id, 'commentable_type' => Question::class, 'commentable_id' => $q4->id, 'parent_id' => null],
            ['content' => "Great question. The TLB (Translation Lookaside Buffer) is an important part of the answer here — it's what makes virtual memory usable in practice despite the overhead."]
        );

        $this->command->info('  Comments: 5 created');

        // ── 11. Votes ─────────────────────────────────────────────────────────

        $voteData = [
            // articles
            [Article::class, $a2->id, $rahul->id,  1],
            [Article::class, $a2->id, $sneha->id,  1],
            [Article::class, $a2->id, $ankit->id,  1],
            [Article::class, $a2->id, $aditya->id, 1],
            [Article::class, $a5->id, $priya->id,  1],
            [Article::class, $a5->id, $rahul->id,  1],
            [Article::class, $a6->id, $rahul->id,  1],
            [Article::class, $a6->id, $sneha->id,  1],
            [Article::class, $a6->id, $ankit->id,  1],
            [Article::class, $a1->id, $priya->id,  1],
            [Article::class, $a1->id, $ankit->id,  1],
            // questions
            [Question::class, $q7->id, $priya->id,  1],
            [Question::class, $q7->id, $sneha->id,  1],
            [Question::class, $q5->id, $rahul->id,  1],
            [Question::class, $q5->id, $ankit->id,  1],
            [Question::class, $q3->id, $aditya->id, 1],
            [Question::class, $q1->id, $priya->id,  1],
            // answers
            [Answer::class, $ans1a->id, $priya->id,  1],
            [Answer::class, $ans1a->id, $sneha->id,  1],
            [Answer::class, $ans7a->id, $ankit->id,  1],
            [Answer::class, $ans7a->id, $sneha->id,  1],
            [Answer::class, $ans5a->id, $priya->id,  1],
            [Answer::class, $ans2a->id, $rahul->id,  1],
        ];

        foreach ($voteData as [$type, $id, $userId, $value]) {
            Vote::firstOrCreate(
                ['user_id' => $userId, 'votable_type' => $type, 'votable_id' => $id],
                ['value' => $value]
            );
        }

        $this->command->info('  Votes: ' . count($voteData) . ' cast');

        // ── 12. Bookmarks ─────────────────────────────────────────────────────

        $bookmarkData = [
            [Article::class, $a2->id, $rahul->id],
            [Article::class, $a6->id, $ankit->id],
            [Article::class, $a5->id, $priya->id],
            [Article::class, $a1->id, $sneha->id],
            [Question::class, $q7->id, $aditya->id],
            [Question::class, $q5->id, $ankit->id],
            [Document::class, $doc1->id, $priya->id],
            [Document::class, $doc2->id, $aditya->id],
            [Document::class, $doc4->id, $rahul->id],
        ];

        foreach ($bookmarkData as [$type, $id, $userId]) {
            Bookmark::firstOrCreate([
                'user_id'           => $userId,
                'bookmarkable_type' => $type,
                'bookmarkable_id'   => $id,
            ]);
        }

        $this->command->info('  Bookmarks: ' . count($bookmarkData) . ' saved');

        // ── 13. Notifications ─────────────────────────────────────────────────

        $notifData = [
            [$rahul,  'answer_accepted', ['message' => 'Ankit upvoted your answer on "What is time complexity of Floyd\'s heapify?"',  'link' => route('questions.show', $q1->id), 'actor' => 'Ankit']],
            [$priya,  'vote_received',   ['message' => 'Rahul Verma upvoted your article "React Hooks Deep Dive"', 'link' => route('articles.show', $a2->slug), 'actor' => 'Rahul']],
            [$sneha,  'answer_accepted', ['message' => 'Your answer on "INNER JOIN vs WHERE" was accepted by Aditya Kumar', 'link' => route('questions.show', $q3->id), 'actor' => 'Aditya']],
            [$aditya, 'answer_posted',   ['message' => 'Priya Singh answered your question on virtual memory', 'link' => route('questions.show', $q4->id), 'actor' => 'Priya']],
            [$ankit,  'new_follower',    ['message' => 'Priya Singh started following you', 'link' => route('profile.show', $priya->username), 'actor' => 'Priya']],
            [$priya,  'comment_posted',  ['message' => 'Aditya Kumar commented on your article "React Hooks Deep Dive"', 'link' => route('articles.show', $a2->slug), 'actor' => 'Aditya']],
            [$rahul,  'new_follower',    ['message' => 'Sneha Patel started following you', 'link' => route('profile.show', $sneha->username), 'actor' => 'Sneha']],
        ];

        foreach ($notifData as [$user, $type, $data]) {
            // use type + notifiable_id for idempotency since data is stored as text (not jsonb)
            if (!$user->notifications()->where('type', $type)->exists()) {
                Notification::notify($user, $type, $data);
            }
        }

        $this->command->info('  Notifications: ' . count($notifData) . ' created');

        // ── 14. Badges ────────────────────────────────────────────────────────

        $goldBadge = Badge::firstOrCreate(
            ['name' => 'Gold Scholar'],
            ['description' => 'Earned by reaching 1000 reputation points.', 'icon' => '🥇', 'color' => 'yellow', 'criteria' => 'reputation >= 1000']
        );

        $silverBadge = Badge::firstOrCreate(
            ['name' => 'Silver Scholar'],
            ['description' => 'Earned by reaching 500 reputation points.', 'icon' => '🥈', 'color' => 'slate', 'criteria' => 'reputation >= 500']
        );

        $bronzeBadge = Badge::firstOrCreate(
            ['name' => 'Bronze Scholar'],
            ['description' => 'Earned by reaching 100 reputation points.', 'icon' => '🥉', 'color' => 'amber', 'criteria' => 'reputation >= 100']
        );

        $admin->badges()->syncWithoutDetaching([$goldBadge->id   => ['earned_at' => now()->subMonths(2)]]);
        $priya->badges()->syncWithoutDetaching([$silverBadge->id  => ['earned_at' => now()->subMonth()]]);
        $rahul->badges()->syncWithoutDetaching([$silverBadge->id  => ['earned_at' => now()->subWeeks(3)]]);
        $sneha->badges()->syncWithoutDetaching([$silverBadge->id  => ['earned_at' => now()->subWeeks(2)]]);
        $ankit->badges()->syncWithoutDetaching([$bronzeBadge->id  => ['earned_at' => now()->subWeek()]]);
        $aditya->badges()->syncWithoutDetaching([$bronzeBadge->id => ['earned_at' => now()->subDays(3)]]);

        $this->command->info('  Badges: 3 types, awarded to all users');

        $this->command->info('');
        $this->command->info('✅ Demo seeding complete!');
        $this->command->info('');
        $this->command->info('  Login credentials:');
        $this->command->info('  admin@synapse.dev   / password  (Admin)');
        $this->command->info('  priya@synapse.dev   / password  (Editor, 840 rep)');
        $this->command->info('  rahul@synapse.dev   / password  (Editor, 620 rep)');
        $this->command->info('  ankit@synapse.dev   / password  (390 rep)');
        $this->command->info('  sneha@synapse.dev   / password  (510 rep)');
        $this->command->info('  aditya@synapse.dev  / password  (140 rep)');
    }
}
