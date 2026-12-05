<?php

namespace App\Support;

class AiMagazineCatalog
{
    /**
     * Four complete 5-page English Digital E-Magazine issues for learning AI & English vocabulary.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function all(?string $locale = null): array
    {
        if (($locale ?? app()->getLocale()) === 'id') {
            return AiMagazineCatalogId::all();
        }

        return [
            'ai-foundations' => [
                'slug' => 'ai-foundations',
                'issue_no' => 'ISSUE 01',
                'nav_label' => '01 · How AI Works',
                'pill' => 'Issue 01',
                'subtitle' => '5 Pages · AI Basics',
                'focus' => 'HOW AI ACTUALLY WORKS',
                'card_desc' => 'Learn what happens inside Large Language Models, from word tokens and neural weights to the 2017 Transformer breakthrough.',
                'cutout' => 'images/cards/mag_data_cutout.png',
                'cutout_alt' => 'High school student holding an open laptop',
                'cover_cutout' => 'images/cards/mag_data_cutout.png',
                'badge_edition' => 'ISSUE 01 · FOUNDATIONS OF ARTIFICIAL INTELLIGENCE',
                'title' => 'How AI Actually Works: From Tokens to Transformers',
                'deck' => 'Understand why generative AI predicts patterns rather than thinking like a person, and master the core English vocabulary used by AI engineers.',
                'teasers' => [
                    ['p' => 'PAGE 02', 't' => 'Tokens & Attention'],
                    ['p' => 'PAGE 03', 't' => '1950 to 2020 Timeline'],
                    ['p' => 'PAGE 04', 't' => 'Fluency vs. Truth'],
                    ['p' => 'PAGE 05', 't' => 'Quiz & PNG Award'],
                ],
                'editorial_heading' => 'Demystifying the "Magic" Behind Modern Chatbots',
                'editorial_p1' => 'When an AI assistant writes a clean English paragraph or explains a Python function in two seconds, it is easy to imagine a miniature human brain inside the server. In reality, modern generative AI relies on probability, linear algebra, and massive text patterns.',
                'editorial_p2' => 'Understanding how these systems work gives you a real advantage. Once you see why a model predicts likely words instead of verifying facts, you immediately become a smarter, sharper reader and technology builder.',
                'vocab' => [
                    ['term' => 'Token', 'pos' => 'noun', 'def' => 'A small chunk of text (a word, part of a word, or punctuation) that an AI model reads and generates one step at a time.'],
                    ['term' => 'Neural Network', 'pos' => 'noun', 'def' => 'Layered mathematical connections inspired loosely by brain neurons that adjust numerical weights during training.'],
                    ['term' => 'Transformer', 'pos' => 'noun', 'def' => 'The 2017 deep-learning architecture that uses self-attention to weigh relationships across all words in a sentence at once.'],
                    ['term' => 'Inference', 'pos' => 'noun', 'def' => 'The stage when a trained AI model actively processes your prompt and predicts an output response.'],
                ],
                'p2' => [
                    'heading' => 'Next-Token Prediction and the Self-Attention Breakthrough',
                    'p1' => 'Traditional computer programs follow strict rules written by programmers. Machine learning flips this process: engineers feed billions of sentences into a neural network so it learns statistical relationships between tokens.',
                    'p2' => 'In 2017, researchers led by Ashish Vaswani introduced the Transformer architecture in their paper "Attention Is All You Need." Instead of reading sentences painfully word by word, self-attention lets a model connect distant words instantly, understanding whether the word "bank" refers to a river edge or a financial institution from surrounding context.',
                    'photo' => 'images/magazine/iss1_c2_datacenter.jpg',
                    'photo_alt' => 'High-density server racks and networking cables inside a modern data center',
                    'photo_title' => 'Context Changes Meaning',
                    'photo_caption' => 'Self-attention scores how strongly every word in your prompt relates to every other word before predicting the next token.',
                    'cards_heading' => 'Four Core Stages Inside Every Generative AI Response',
                    'cards' => [
                        [
                            'tag' => '01 · Tokenization',
                            'title' => 'Splitting Sentences into Number IDs',
                            'body' => 'Computers cannot read raw letters directly. Your English sentence is first sliced into tokens and converted into numerical vectors called embeddings.',
                            'bg' => 'bg-[#EEF9EB] dark:bg-[#162619] border-[#C6E9BE] dark:border-[#25442B]',
                            'pill' => 'bg-[#14532D] text-white',
                        ],
                        [
                            'tag' => '02 · Self-Attention',
                            'title' => 'Mapping Context Across the Prompt',
                            'body' => 'Attention layers compare every token against the rest of the prompt so pronouns, verb tenses, and technical terms stay coherent.',
                            'bg' => 'bg-[#EAF3FA] dark:bg-[#142230] border-[#BFE0F5] dark:border-[#243E57]',
                            'pill' => 'bg-[#1E3A8A] text-white',
                        ],
                        [
                            'tag' => '03 · Probability Ranking',
                            'title' => 'Scoring Thousands of Possible Next Words',
                            'body' => 'The model calculates a probability score for every token in its vocabulary and selects a high-likelihood continuation.',
                            'bg' => 'bg-[#ECE4FF] dark:bg-[#231D3A] border-[#D4C4FC] dark:border-[#3D3363]',
                            'pill' => 'bg-[#4422C5] text-white',
                        ],
                        [
                            'tag' => '04 · Human Alignment',
                            'title' => 'Refining Helpful Behavior With Feedback',
                            'body' => 'Human reviewers rate model answers during post-training so the assistant learns to follow instructions politely and refuse unsafe requests.',
                            'bg' => 'bg-[#FAF0D7] dark:bg-[#2B2314] border-[#EED9A4] dark:border-[#4A3C22]',
                            'pill' => 'bg-[#92400E] text-white',
                        ],
                    ],
                ],
                'p3' => [
                    'heading' => 'Key Milestones That Built Modern Artificial Intelligence',
                    'sub' => 'Verified historical milestones from early computing theory to modern Transformer foundation models.',
                    'chart_eyebrow' => 'INFOGRAPHIC 01 · PARAMETER SCALE GROWTH IN EARLY LLMS',
                    'chart_question' => 'How rapidly did model parameter counts grow across landmark Transformer releases (2018 to 2020)?',
                    'bars' => [
                        ['label' => '2018 · GPT-1 (117 million parameters)', 'value_text' => '0.12B', 'width' => '6%', 'color' => 'bg-[#6D5CE7]'],
                        ['label' => '2019 · GPT-2 (1.5 billion parameters)', 'value_text' => '1.5B', 'width' => '18%', 'color' => 'bg-[#4F46E5]'],
                        ['label' => '2020 · GPT-3 Few-Shot Paper (175 billion parameters)', 'value_text' => '175B', 'width' => '94%', 'color' => 'bg-[#C82E29]'],
                    ],
                    'chart_source' => 'Sources: Radford et al. (2018, 2019) and Brown et al. (2020), "Language Models are Few-Shot Learners."',
                    'stat1_eyebrow' => 'CONCEPTUAL BIRTHPLACE (1950 & 1956)',
                    'stat1_big' => '1956',
                    'stat1_desc' => 'Six years after Alan Turing proposed his 1950 "Imitation Game," John McCarthy and colleagues coined the term "Artificial Intelligence" at the 1956 Dartmouth Summer Research Project.',
                    'stat2_eyebrow' => 'THE TRANSFORMER SHIFT (2017)',
                    'stat2_big' => '2017',
                    'stat2_desc' => 'Publication year of "Attention Is All You Need" by Vaswani et al., introducing parallel self-attention that powers virtually every modern Large Language Model.',
                    'steps_eyebrow' => 'INFOGRAPHIC 02 · FROM PROMPT TO OUTPUT',
                    'steps_title' => 'Four Steps That Happen in Milliseconds When You Press Enter',
                    'steps' => [
                        ['s' => 'Step 1', 't' => 'Split Into Tokens', 'd' => 'Your English prompt is broken into sub-word tokens.'],
                        ['s' => 'Step 2', 't' => 'Embed Vectors', 'd' => 'Each token maps to a multi-dimensional meaning coordinate.'],
                        ['s' => 'Step 3', 't' => 'Attend Context', 'd' => 'Transformer layers link related concepts across sentences.'],
                        ['s' => 'Step 4', 't' => 'Stream Tokens', 'd' => 'Predicted tokens decode back into readable English text.'],
                    ],
                ],
                'p4' => [
                    'heading' => 'Statistical Fluency vs. Real-World Understanding',
                    'intro' => 'Because Large Language Models excel at predicting natural English sentences, people often mistake smooth grammar for guaranteed accuracy.',
                    'for_title' => 'What Pattern Prediction Does Remarkably Well',
                    'for_points' => [
                        ['b' => '1. Cross-Language Translation & Summarization:', 't' => 'Models recognize structural parallels across English and Bahasa Indonesia, helping students grasp unfamiliar terminology quickly.'],
                        ['b' => '2. Code & Syntax Pattern Recognition:', 't' => 'Because programming languages follow strict grammar rules, Transformers spot missing brackets, types, and boilerplate patterns fast.'],
                        ['b' => '3. Brainstorming Diverse Angles:', 't' => 'Rapidly suggesting outlines, analogies, and practice questions gives learners a strong starting structure.'],
                    ],
                    'against_title' => 'Where Pure Prediction Falls Short',
                    'against_points' => [
                        ['b' => '1. Sounding Right While Being Wrong:', 't' => 'A model optimizes for plausible-sounding text, so it can state an incorrect date or formula in a very confident tone.'],
                        ['b' => '2. No Direct Real-World Experience:', 't' => 'Unlike human mentors, a text model has never physically wired a network rack or tested a circuit in a school lab.'],
                        ['b' => '3. Static Training Cutoffs:', 't' => 'Without live search tools, base models do not automatically know events that happened after their training data cutoff.'],
                    ],
                    'verdict' => 'Understanding that AI is a probability engine frees you from blind trust: appreciate its speed with language, and always verify its facts.',
                ],
                'p5' => [
                    'table_heading' => 'Rule-Based Programming vs. Machine Learning at a Glance',
                    'col1' => 'Feature',
                    'col2' => 'Classical Rule-Based Code',
                    'col3' => 'Machine Learning / LLM',
                    'col2_tone' => 'text-[#1E3A8A] dark:text-[#93C5FD]',
                    'col3_tone' => 'text-[#14532D] dark:text-[#86EFAC]',
                    'rows' => [
                        ['Rule Creation', 'Humans write explicit if/else rules line by line.', 'Model learns statistical weights from large datasets.'],
                        ['Best Use Case', 'Exact math, banking ledgers, deterministic logic.', 'Natural language, translation, image & pattern tasks.'],
                        ['Failure Mode', 'Crashes or stops on unexpected input formats.', 'May generate fluent but inaccurate hallucinations.'],
                    ],
                    'quiz' => [
                        [
                            'q' => '1. Which 2017 research paper introduced the Transformer architecture behind modern LLMs?',
                            'options' => ['a' => 'Attention Is All You Need', 'b' => 'Computing Machinery 1950', 'c' => 'The 2 Sigma Classroom'],
                            'correct' => 'a',
                        ],
                        [
                            'q' => '2. Where was the term "Artificial Intelligence" officially coined in 1956?',
                            'options' => ['a' => 'Silicon Valley Expo', 'b' => 'The Dartmouth Summer Research Project', 'c' => 'Oxford Debate Hall'],
                            'correct' => 'b',
                        ],
                        [
                            'q' => '3. What is a "token" in a Large Language Model?',
                            'options' => ['a' => 'A physical USB security key', 'b' => 'A chunk of text processed by the model', 'c' => 'A Wi-Fi router cable'],
                            'correct' => 'b',
                        ],
                        [
                            'q' => '4. Why can a language model produce a confident factual mistake?',
                            'options' => ['a' => 'It predicts probable word patterns rather than verifying truth', 'b' => 'It refuses to read English verbs', 'c' => 'It deletes its own memory every minute'],
                            'correct' => 'a',
                        ],
                    ],
                    'key_summary' => '1. Attention Is All You Need, 2. Dartmouth Project, 3. Chunk of text, 4. Predicts word patterns',
                    'sources' => [
                        'Turing, A. M. (1950). Computing Machinery and Intelligence. Mind, 59(236), 433 to 460.',
                        'McCarthy, J., Minsky, M., Rochester, N., & Shannon, C. E. (1955/1956). A Proposal for the Dartmouth Summer Research Project on Artificial Intelligence.',
                        'Vaswani, A., et al. (2017). Attention Is All You Need. Advances in Neural Information Processing Systems (NeurIPS).',
                        'Brown, T., et al. (2020). Language Models are Few-Shot Learners. NeurIPS 33, 1877 to 1901.',
                    ],
                    'award_title' => 'Issue 01 · AI Foundations',
                    'award_body' => 'For completing all 5 pages and the comprehension quiz of Issue 01: How AI Actually Works:',
                ],
                'carousel_photos' => [
                    1 => ['img' => 'images/magazine/iss1_c1_chatbot.jpg', 'alt' => 'Developer laptop displaying clean code and prompt workspace on a modern desk'],
                    2 => ['img' => 'images/magazine/iss1_c2_datacenter.jpg', 'alt' => 'Data center server racks powering neural network training and inference'],
                    3 => ['img' => 'images/magazine/iss1_c3_analytics.jpg', 'alt' => 'Quantitative growth charts and model performance metrics on a monitor'],
                    4 => ['img' => 'images/magazine/iss1_c4_hardware_lab.jpg', 'alt' => 'Engineering students testing real-world robotics and electronics hardware in a lab'],
                    5 => ['img' => 'images/magazine/iss1_c5_code_screen.jpg', 'alt' => 'Close-up of structured programming code on a dark laptop display'],
                ],
            ],

            'ai-for-students' => [
                'slug' => 'ai-for-students',
                'issue_no' => 'ISSUE 02',
                'nav_label' => '02 · AI for Study',
                'pill' => 'Issue 02',
                'subtitle' => '5 Pages · Study Habits',
                'focus' => 'HOW AI HELPS STUDENTS LEARN',
                'card_desc' => 'Discover personalized 24/7 tutoring, UNESCO and Pew teen adoption data, and how to study with AI without losing sharp thinking.',
                'cutout' => 'images/cards/mag_tutor_cutout.png',
                'cutout_alt' => 'High school girl holding an open colorful study notebook',
                'cover_cutout' => 'images/cards/mag_tutor_cutout.png',
                'badge_edition' => 'ISSUE 02 · ARTIFICIAL INTELLIGENCE IN EDUCATION',
                'title' => 'How AI Helps Students Learn: Study Partner, Not a Shortcut',
                'deck' => 'From 24/7 grammar coaching and code debugging hints to instant practice quizzes, discover how AI supports active learning when human curiosity stays in charge.',
                'teasers' => [
                    ['p' => 'PAGE 02', 't' => '24/7 Personal Tutoring'],
                    ['p' => 'PAGE 03', 't' => 'UNESCO & Pew Data'],
                    ['p' => 'PAGE 04', 't' => 'Benefits vs. Risks'],
                    ['p' => 'PAGE 05', 't' => 'Quiz & PNG Award'],
                ],
                'editorial_heading' => 'Why Every Student Needs Digital Wisdom Alongside AI',
                'editorial_p1' => 'Walk into almost any high school study session today, and artificial intelligence is part of the conversation. Students use AI tools to untangle difficult English readings, inspect programming bugs, or quiz themselves before an exam.',
                'editorial_p2' => 'Yet having a fast tool is not the same as learning deeply. This issue examines the educational research behind one-to-one tutoring, real teen survey numbers, and habits that strengthen your own mind.',
                'vocab' => [
                    ['term' => 'Formative Feedback', 'pos' => 'noun', 'def' => 'Immediate, ongoing guidance during practice that helps a student fix misunderstandings before a final test.'],
                    ['term' => 'Active Recall', 'pos' => 'noun', 'def' => 'Strengthening memory by actively testing yourself with questions rather than passively re-reading notes.'],
                    ['term' => 'Hallucination', 'pos' => 'noun', 'def' => 'An AI output that sounds fluent and confident but contains invented facts, citations, or incorrect steps.'],
                    ['term' => 'Cognitive Offloading', 'pos' => 'noun', 'def' => 'Handing mental effort over to an external tool; helpful for routine tasks, harmful when it replaces core thinking.'],
                ],
                'p2' => [
                    'heading' => 'Solving the One-to-One Feedback Gap in Busy Classrooms',
                    'p1' => 'In 1984, educational psychologist Benjamin Bloom published a landmark study known as "The 2 Sigma Problem." Bloom found that students who received individualized one-to-one tutoring outperformed roughly 98% of students taught in a conventional 1:30 classroom.',
                    'p2' => 'Schools cannot assign a personal human tutor to every student late at night before an exam. Thoughtfully used AI study coaches help narrow this feedback gap by offering patient, step-by-step explanations whenever a learner gets stuck.',
                    'photo' => 'images/magazine/iss2_c2_mentoring.jpg',
                    'photo_alt' => 'Mentor guiding a student one-on-one at a laptop',
                    'photo_title' => 'Patience Without Classroom Anxiety',
                    'photo_caption' => 'Shy learners often hesitate to ask basic questions in front of peers. An AI study coach can re-explain the same grammar rule five ways without judgment.',
                    'cards_heading' => 'Four Practical Ways AI Helps Students Master Difficult Subjects',
                    'cards' => [
                        [
                            'tag' => '01 · Step-by-Step Simplification',
                            'title' => 'Breaking Complex Topics into Everyday Analogies',
                            'body' => 'Students can ask AI to explain tough concepts like network protocols or English conditional sentences with simple analogies first, then graduate to textbook definitions.',
                            'bg' => 'bg-[#EEF9EB] dark:bg-[#162619] border-[#C6E9BE] dark:border-[#25442B]',
                            'pill' => 'bg-[#14532D] text-white',
                        ],
                        [
                            'tag' => '02 · Language & Writing Coach',
                            'title' => 'Instant Grammar, Vocabulary, and Tone Feedback',
                            'body' => 'English learners can check formal emails or speech drafts, get immediate feedback on verb tense and politeness, and learn why each revision improves clarity.',
                            'bg' => 'bg-[#EAF3FA] dark:bg-[#142230] border-[#BFE0F5] dark:border-[#243E57]',
                            'pill' => 'bg-[#1E3A8A] text-white',
                        ],
                        [
                            'tag' => '03 · Active Recall Generator',
                            'title' => 'Turning Class Notes into Practice Quizzes',
                            'body' => 'Students can paste their own study notes and ask AI to quiz them one question at a time, turning passive reading into active recall.',
                            'bg' => 'bg-[#ECE4FF] dark:bg-[#231D3A] border-[#D4C4FC] dark:border-[#3D3363]',
                            'pill' => 'bg-[#4422C5] text-white',
                        ],
                        [
                            'tag' => '04 · Code & Lab Debugging Hints',
                            'title' => 'Explaining Why an Error Happened in Technical Labs',
                            'body' => 'Instead of copying finished code blindly, programming and networking students can ask what an error message means and which line to inspect first.',
                            'bg' => 'bg-[#FAF0D7] dark:bg-[#2B2314] border-[#EED9A4] dark:border-[#4A3C22]',
                            'pill' => 'bg-[#92400E] text-white',
                        ],
                    ],
                ],
                'p3' => [
                    'heading' => 'By the Numbers: How Fast Are Teenagers Adopting AI for Schoolwork?',
                    'sub' => 'Verified figures from Pew Research Center teen surveys, UNESCO global guidance, and Benjamin Bloom.',
                    'chart_eyebrow' => 'INFOGRAPHIC 01 · PEW RESEARCH CENTER TEEN SURVEYS',
                    'chart_question' => 'What share of surveyed teens (ages 13 to 17) report using AI chatbots to help with schoolwork?',
                    'bars' => [
                        ['label' => '2023 Survey (ChatGPT for schoolwork)', 'value_text' => '13%', 'width' => '13%', 'color' => 'bg-[#6D5CE7]'],
                        ['label' => '2024 Survey (Doubled in one year)', 'value_text' => '26%', 'width' => '26%', 'color' => 'bg-[#4F46E5]'],
                        ['label' => '2025 Survey (AI chatbots broadly for schoolwork)', 'value_text' => '54%', 'width' => '54%', 'color' => 'bg-[#C82E29]'],
                    ],
                    'chart_source' => 'Source: Pew Research Center surveys of U.S. teens ages 13 to 17 (fielded 2023, 2024, and late 2025).',
                    'stat1_eyebrow' => 'UNESCO GLOBAL GUIDANCE (2023)',
                    'stat1_big' => 'Age 13+',
                    'stat1_desc' => 'Minimum age recommended by UNESCO in its September 2023 Guidance for Generative AI in Education and Research for independent student use.',
                    'stat2_eyebrow' => "BLOOM'S TUTORING BENCHMARK (1984)",
                    'stat2_big' => '98th %ile',
                    'stat2_desc' => 'Average performance of one-to-one tutored learners compared with students in a conventional 1:30 classroom (2 standard deviations).',
                    'steps_eyebrow' => 'INFOGRAPHIC 02 · THE 4-STEP HUMAN-FIRST STUDY CYCLE',
                    'steps_title' => 'How to Learn With AI Without Losing Your Own Thinking Skills',
                    'steps' => [
                        ['s' => 'Step 1', 't' => 'Try It Yourself First', 'd' => 'Write your own draft answer or code before opening AI.'],
                        ['s' => 'Step 2', 't' => 'Ask for Clues Only', 'd' => 'Request hints and explanations rather than finished homework.'],
                        ['s' => 'Step 3', 't' => 'Verify Every Fact', 'd' => 'Cross-check dates, formulas, and quotes against trusted sources.'],
                        ['s' => 'Step 4', 't' => 'Close AI & Retest', 'd' => 'Solve a fresh practice problem solo to prove real mastery.'],
                    ],
                ],
                'p4' => [
                    'heading' => 'Does AI Empower Student Thinking or Weaken It?',
                    'intro' => 'Educators worldwide debate whether generative AI belongs in daily study routines. Examining both sides shows that the outcome depends on how the learner uses the tool.',
                    'for_title' => 'Personalized Support at Every Student Pace',
                    'for_points' => [
                        ['b' => '1. Immediate Formative Feedback:', 't' => 'Rather than waiting days to discover a grammar mistake, students get instant explanations while the lesson is still fresh.'],
                        ['b' => '2. Lowering the English Barrier:', 't' => 'Students reading dense technical articles in English can ask for clear vocabulary breakdowns and local examples.'],
                        ['b' => '3. Accessible Formats:', 't' => 'Dense textbook chapters can be reorganized into structured study checklists, dialogues, or review questions.'],
                    ],
                    'against_title' => 'Over-Reliance, Hallucinations, and Privacy',
                    'against_points' => [
                        ['b' => '1. Confident Errors ("Hallucinations"):', 't' => 'Generative AI predicts word patterns rather than verifying truth, sometimes inventing false citations or buggy logic.'],
                        ['b' => '2. Skill Erosion:', 't' => 'Copying AI-generated essays bypasses mental effort, weakening a student writing voice and exam readiness.'],
                        ['b' => '3. Student Data Privacy:', 't' => 'As UNESCO warns, pasting personal records into public chatbots can expose private student information.'],
                    ],
                    'verdict' => 'Treat AI like a bicycle for study, not an autopilot: a bicycle helps you travel farther only when your own legs keep pedaling.',
                ],
                'p5' => [
                    'table_heading' => 'Passive Copying vs. Active Study Prompts',
                    'col1' => 'Study Goal',
                    'col2' => 'Passive Prompt (Hurts Learning)',
                    'col3' => 'Active Study Prompt (Builds Skill)',
                    'col2_tone' => 'text-[#991B1B] dark:text-[#FCA5A5]',
                    'col3_tone' => 'text-[#14532D] dark:text-[#86EFAC]',
                    'rows' => [
                        ['English Writing', '"Write a formal internship email for me."', '"Here is my draft email. Point out three grammar or tone improvements and explain why."'],
                        ['Exam Revision', '"Summarize this chapter so I can skip reading."', '"I read this chapter on networks. Ask me 5 short questions one by one and check my answers."'],
                        ['Debugging Code', '"Fix my PHP file and give me the full code."', '"Explain what this SQLSTATE error means and give me a hint on which line to check."'],
                    ],
                    'quiz' => [
                        [
                            'q' => '1. In Benjamin Bloom 1984 study, one-to-one tutored students outperformed roughly what share of a conventional class?',
                            'options' => ['a' => '25% of students', 'b' => '98% of students', 'c' => '50% of students'],
                            'correct' => 'b',
                        ],
                        [
                            'q' => '2. In Pew Research Center 2025 teen survey, what share of surveyed teens used AI chatbots for schoolwork?',
                            'options' => ['a' => '5%', 'b' => '13%', 'c' => '54%'],
                            'correct' => 'c',
                        ],
                        [
                            'q' => '3. What minimum age did UNESCO recommend in 2023 for independent student use of generative AI?',
                            'options' => ['a' => 'Age 9', 'b' => 'Age 13', 'c' => 'Age 20'],
                            'correct' => 'b',
                        ],
                        [
                            'q' => '4. What is "cognitive offloading" when misused in schoolwork?',
                            'options' => ['a' => 'Handing over core thinking to AI until your own skills weaken', 'b' => 'Upgrading computer RAM', 'c' => 'Taking handwritten notes'],
                            'correct' => 'a',
                        ],
                    ],
                    'key_summary' => '1. 98%, 2. 54%, 3. Age 13, 4. Handing over core thinking',
                    'sources' => [
                        'UNESCO (2023). Guidance for Generative AI in Education and Research. Paris: UNESCO.',
                        'Pew Research Center (2023, 2025, 2026). Teens, Social Media, and AI Chatbots for Schoolwork Surveys.',
                        'Bloom, B. S. (1984). The 2 Sigma Problem: The Search for Methods of Group Instruction as Effective as One-to-One Tutoring. Educational Researcher.',
                    ],
                    'award_title' => 'Issue 02 · AI for Student Learning',
                    'award_body' => 'For completing all 5 pages and the comprehension quiz of Issue 02: How AI Helps Students Learn:',
                ],
                'carousel_photos' => [
                    1 => ['img' => 'images/magazine/iss2_c1_study_group.jpg', 'alt' => 'Students studying together around laptops and notebooks'],
                    2 => ['img' => 'images/magazine/iss2_c2_mentoring.jpg', 'alt' => 'One-on-one mentoring session at a laptop'],
                    3 => ['img' => 'images/magazine/iss2_c3_teen_study.jpg', 'alt' => 'Student writing study notes carefully at a wooden desk'],
                    4 => ['img' => 'images/magazine/iss2_c4_handwritten_notes.jpg', 'alt' => 'Open textbook and handwritten study notes for critical thinking'],
                    5 => ['img' => 'images/magazine/iss2_c5_active_recall.jpg', 'alt' => 'Students participating in an active classroom learning session'],
                ],
            ],

            'prompt-engineering' => [
                'slug' => 'prompt-engineering',
                'issue_no' => 'ISSUE 03',
                'nav_label' => '03 · Prompt Craft',
                'pill' => 'Issue 03',
                'subtitle' => '5 Pages · English Prompts',
                'focus' => 'ENGLISH PROMPT ENGINEERING',
                'card_desc' => 'Master Zero-Shot, Few-Shot, and Chain-of-Thought prompting in English to get clearer explanations and sharpen your own writing.',
                'cutout' => 'images/cards/mag_prompt_cutout.png',
                'cutout_alt' => 'Indonesian senior high school student with glasses holding a prompt bubble card and tablet',
                'cover_cutout' => 'images/cards/mag_prompt_cutout.png',
                'badge_edition' => 'ISSUE 03 · COMMUNICATING CLEARLY WITH AI IN ENGLISH',
                'title' => 'Prompt Engineering: How Clear English Unlocks Smarter AI Answers',
                'deck' => 'Why vague three-word questions produce generic answers, and how structuring Role, Context, Task, and Constraints improves both AI output and your English communication.',
                'teasers' => [
                    ['p' => 'PAGE 02', 't' => '4-Part Prompt Formula'],
                    ['p' => 'PAGE 03', 't' => 'CoT & Few-Shot Science'],
                    ['p' => 'PAGE 04', 't' => 'Clarity vs. Shortcut Myths'],
                    ['p' => 'PAGE 05', 't' => 'Quiz & PNG Award'],
                ],
                'editorial_heading' => 'Good Prompting Is Really Clear English Writing in Disguise',
                'editorial_p1' => 'Many learners blame an AI tool when it gives a shallow, textbook-sounding answer. Yet most weak outputs start with a vague prompt such as "explain networking" or "help with English."',
                'editorial_p2' => 'Practicing prompt engineering teaches a surprisingly timeless human skill: stating context, defining your goal precisely, giving concrete examples, and asking for step-by-step reasoning in clear English.',
                'vocab' => [
                    ['term' => 'Zero-Shot Prompt', 'pos' => 'noun', 'def' => 'Asking a model to perform a task directly using instructions alone, without giving any prior examples.'],
                    ['term' => 'Few-Shot Prompting', 'pos' => 'noun', 'def' => 'Providing two or three input-output examples inside your prompt so the model follows your exact format and tone.'],
                    ['term' => 'Chain-of-Thought', 'pos' => 'noun', 'def' => 'Asking a model to break a problem into intermediate reasoning steps before stating its final answer.'],
                    ['term' => 'Context Window', 'pos' => 'noun', 'def' => 'The maximum amount of text (prompt plus conversation history) an AI model can hold in active attention at one time.'],
                ],
                'p2' => [
                    'heading' => 'The Four Building Blocks of a High-Clarity English Prompt',
                    'p1' => 'When you ask a human teacher for help, you naturally share what grade you are in, which lesson you are studying, and where you got stuck. An AI model needs that exact same context window framing.',
                    'p2' => 'Combining Role, Context, Specific Task, and Output Constraints turns a vague or overly broad request into a focused learning conversation tailored to your exact English level.',
                    'photo' => 'images/magazine/iss3_c2_structured_notes.jpg',
                    'photo_alt' => 'Organized planning notes arranged systematically on a whiteboard',
                    'photo_title' => 'Specificity Shapes Quality',
                    'photo_caption' => 'Naming your current level, target format, and desired explanation depth prevents generic walls of text.',
                    'cards_heading' => 'The R-C-T-C Framework for Student Prompts',
                    'cards' => [
                        [
                            'tag' => '01 · Role (Who)',
                            'title' => 'Set an Encouraging Tutor Persona',
                            'body' => 'Example: "Act as a patient English speaking coach for an Indonesian Grade 11 vocational student."',
                            'bg' => 'bg-[#EEF9EB] dark:bg-[#162619] border-[#C6E9BE] dark:border-[#25442B]',
                            'pill' => 'bg-[#14532D] text-white',
                        ],
                        [
                            'tag' => '02 · Context (Background)',
                            'title' => 'Share What You Already Know',
                            'body' => 'Example: "I understand simple past tense, but I keep mixing it up with present perfect when writing project reports."',
                            'bg' => 'bg-[#EAF3FA] dark:bg-[#142230] border-[#BFE0F5] dark:border-[#243E57]',
                            'pill' => 'bg-[#1E3A8A] text-white',
                        ],
                        [
                            'tag' => '03 · Task (Action Verb)',
                            'title' => 'Use Precise English Instruction Verbs',
                            'body' => 'Use clear verbs such as "Compare," "Quiz me," "Critique my draft," or "Explain step by step" instead of vague requests.',
                            'bg' => 'bg-[#ECE4FF] dark:bg-[#231D3A] border-[#D4C4FC] dark:border-[#3D3363]',
                            'pill' => 'bg-[#4422C5] text-white',
                        ],
                        [
                            'tag' => '04 · Constraints (Format)',
                            'title' => 'Define Length, Language, and Guardrails',
                            'body' => 'Example: "Give 3 short tech-related examples under 120 words, and ask me one practice question without revealing the answer."',
                            'bg' => 'bg-[#FAF0D7] dark:bg-[#2B2314] border-[#EED9A4] dark:border-[#4A3C22]',
                            'pill' => 'bg-[#92400E] text-white',
                        ],
                    ],
                ],
                'p3' => [
                    'heading' => 'The Research Behind Few-Shot and Chain-of-Thought Prompting',
                    'sub' => 'Peer-reviewed breakthroughs showing how prompt structure dramatically changes model reasoning accuracy.',
                    'chart_eyebrow' => 'INFOGRAPHIC 01 · PROMPTING PARADIGMS COMPARED',
                    'chart_question' => 'How much guidance does each prompting technique give the model before it answers?',
                    'bars' => [
                        ['label' => 'Zero-Shot (Instruction only, 0 examples)', 'value_text' => 'Basic', 'width' => '28%', 'color' => 'bg-[#6D5CE7]'],
                        ['label' => 'Few-Shot (Instruction + 2 to 5 concrete examples · Brown et al., 2020)', 'value_text' => 'Structured', 'width' => '64%', 'color' => 'bg-[#4F46E5]'],
                        ['label' => 'Chain-of-Thought (Examples + step-by-step reasoning · Wei et al., 2022)', 'value_text' => 'Multi-Step', 'width' => '92%', 'color' => 'bg-[#C82E29]'],
                    ],
                    'chart_source' => 'Sources: Brown et al. (2020) NeurIPS; Wei et al. (2022) "Chain-of-Thought Prompting Elicits Reasoning in Large Language Models."',
                    'stat1_eyebrow' => 'FEW-SHOT LEARNING (2020)',
                    'stat1_big' => '2 to 5x',
                    'stat1_desc' => 'Adding just two to five clear input-output examples inside a prompt ("few-shot") teaches an LLM your desired style without retraining weights.',
                    'stat2_eyebrow' => 'CHAIN-OF-THOUGHT (2022)',
                    'stat2_big' => 'Step-by-Step',
                    'stat2_desc' => 'Wei et al. (2022) proved that prompting large models to write intermediate reasoning steps boosts accuracy on math, logic, and symbolic problems.',
                    'steps_eyebrow' => 'INFOGRAPHIC 02 · ITERATIVE PROMPT REFINEMENT',
                    'steps_title' => 'How Strong Communicators Refine an AI Conversation',
                    'steps' => [
                        ['s' => 'Step 1', 't' => 'Frame R-C-T-C', 'd' => 'State role, context, task, and clear format limits.'],
                        ['s' => 'Step 2', 't' => 'Add 1 Example', 'd' => 'Show one sample sentence or format you expect back.'],
                        ['s' => 'Step 3', 't' => 'Request Steps', 'd' => 'Ask the model to explain its reasoning step by step.'],
                        ['s' => 'Step 4', 't' => 'Follow Up', 'd' => 'Narrow or challenge weak parts in a second turn.'],
                    ],
                ],
                'p4' => [
                    'heading' => 'Is Prompt Engineering a Permanent Career or an Everyday Literacy?',
                    'intro' => 'As AI models grow better at understanding casual speech, tech writers debate whether "prompt engineering" is a narrow trick or a lasting communication skill.',
                    'for_title' => 'Why Structured Prompting Remains Valuable',
                    'for_points' => [
                        ['b' => '1. Forces Clear Human Thinking:', 't' => 'Writing a precise English prompt requires you to clarify what problem you are actually solving before asking for help.'],
                        ['b' => '2. Essential for Software Builders:', 't' => 'Developers building AI-powered web apps must write reliable system prompts, output schemas, and safety rules.'],
                        ['b' => '3. Strengthens Academic English:', 't' => 'Practicing concise instructions, transitions, and constraints directly improves a student technical English writing.'],
                    ],
                    'against_title' => 'Why "Magic Prompt Formulas" Are Overhyped',
                    'against_points' => [
                        ['b' => '1. Subject Knowledge Still Matters Most:', 't' => 'No clever prompt can help you spot a wrong network subnet mask or grammar error if you skip learning the fundamentals.'],
                        ['b' => '2. Copy-Pasted Templates Go Stale:', 't' => 'Memorizing rigid "secret prompts" from social media fails when you face a brand-new real-world problem.'],
                        ['b' => '3. Garbage Context, Garbage Output:', 't' => 'Even a polite prompt produces poor answers if the underlying facts you paste into the prompt are inaccurate.'],
                    ],
                    'verdict' => 'Skip "magic cheat-sheet" hype: treat prompting as clear, structured English communication backed by real subject knowledge.',
                ],
                'p5' => [
                    'table_heading' => 'Upgrading Weak Prompts Into Strong English Prompts',
                    'col1' => 'Scenario',
                    'col2' => 'Vague Prompt',
                    'col3' => 'Structured R-C-T-C Prompt',
                    'col2_tone' => 'text-[#991B1B] dark:text-[#FCA5A5]',
                    'col3_tone' => 'text-[#14532D] dark:text-[#86EFAC]',
                    'rows' => [
                        ['Vocabulary', '"Give me English words."', '"List 6 English verbs for presenting a software project, with Indonesian meanings and 1 sample sentence each."'],
                        ['Math / Logic', '"What is the answer to 18% of 450?"', '"Show how to calculate 18% of 450 step by step so I can check my mental math method."'],
                        ['Speaking', '"Help me practice interview."', '"Act as an IT company interviewer. Ask me one internship question in English and wait for my reply."'],
                    ],
                    'quiz' => [
                        [
                            'q' => '1. What do we call a prompt that gives 2 or 3 input-output examples before asking the model to continue?',
                            'options' => ['a' => 'Zero-shot prompt', 'b' => 'Few-shot prompt', 'c' => 'Offline prompt'],
                            'correct' => 'b',
                        ],
                        [
                            'q' => '2. According to Wei et al. (2022), what does Chain-of-Thought prompting ask an AI model to do?',
                            'options' => ['a' => 'Generate intermediate step-by-step reasoning before the final answer', 'b' => 'Reply using emojis only', 'c' => 'Delete the context window'],
                            'correct' => 'a',
                        ],
                        [
                            'q' => '3. Which 4 elements make up the R-C-T-C student prompt framework in this issue?',
                            'options' => ['a' => 'Router, Cable, Terminal, Cloud', 'b' => 'Role, Context, Task, Constraints', 'c' => 'Read, Copy, Type, Close'],
                            'correct' => 'b',
                        ],
                        [
                            'q' => '4. Why is subject knowledge still essential even when you write a well-structured prompt?',
                            'options' => ['a' => 'You need foundational knowledge to evaluate and verify the AI response', 'b' => 'AI only answers certified teachers', 'c' => 'Prompts cannot use English adjectives'],
                            'correct' => 'a',
                        ],
                    ],
                    'key_summary' => '1. Few-shot prompt, 2. Intermediate step-by-step reasoning, 3. Role-Context-Task-Constraints, 4. Evaluate & verify response',
                    'sources' => [
                        'Brown, T., et al. (2020). Language Models are Few-Shot Learners. Advances in Neural Information Processing Systems (NeurIPS).',
                        'Wei, J., et al. (2022). Chain-of-Thought Prompting Elicits Reasoning in Large Language Models. NeurIPS 35.',
                        'UNESCO (2023). Guidance for Generative AI in Education and Research. Paris: UNESCO.',
                    ],
                    'award_title' => 'Issue 03 · English Prompt Craft',
                    'award_body' => 'For completing all 5 pages and the comprehension quiz of Issue 03: English Prompt Engineering:',
                ],
                'carousel_photos' => [
                    1 => ['img' => 'images/magazine/iss3_c1_typing_prompt.jpg', 'alt' => 'Hands typing a clear English prompt on a laptop keyboard'],
                    2 => ['img' => 'images/magazine/iss3_c2_structured_notes.jpg', 'alt' => 'Structured sticky notes organizing Role, Context, Task, and Constraints'],
                    3 => ['img' => 'images/magazine/iss3_c3_whiteboard_steps.jpg', 'alt' => 'Step-by-step reasoning flow mapped out on a wall diagram'],
                    4 => ['img' => 'images/magazine/iss3_c4_dev_discussion.jpg', 'alt' => 'Software builders collaborating around laptops at a table'],
                    5 => ['img' => 'images/magazine/iss3_c5_presentation.jpg', 'alt' => 'Presenter explaining structured project ideas to a team'],
                ],
            ],

            'ai-ethics-future' => [
                'slug' => 'ai-ethics-future',
                'issue_no' => 'ISSUE 04',
                'nav_label' => '04 · Ethics & Jobs',
                'pill' => 'Issue 04',
                'subtitle' => '5 Pages · Ethics & Careers',
                'focus' => 'AI ETHICS & FUTURE CAREERS',
                'card_desc' => 'Examine algorithmic bias, deepfake safety, data privacy, and World Economic Forum 2025 projections for future tech careers.',
                'cutout' => 'images/cards/mag_debate_cutout.png',
                'cutout_alt' => 'High school student holding green and coral note cards',
                'cover_cutout' => 'images/cards/mag_debate_cutout.png',
                'badge_edition' => 'ISSUE 04 · DIGITAL RESPONSIBILITY & THE 2030 WORKFORCE',
                'title' => 'AI Ethics, Digital Safety & Future Tech Careers (2025 to 2030)',
                'deck' => 'How AI is reshaping global jobs, why algorithmic bias and deepfakes demand critical media literacy, and which human skills remain irreplaceable.',
                'teasers' => [
                    ['p' => 'PAGE 02', 't' => 'Bias, Privacy & Deepfakes'],
                    ['p' => 'PAGE 03', 't' => 'WEF 2025 Jobs Data'],
                    ['p' => 'PAGE 04', 't' => 'Speed vs. Guardrails'],
                    ['p' => 'PAGE 05', 't' => 'Quiz & PNG Award'],
                ],
                'editorial_heading' => 'Building Technology That Respects Truth, Privacy, and People',
                'editorial_p1' => 'Every powerful technology brings new responsibilities. As generative AI creates realistic images, voices, and code in seconds, society faces urgent questions around data privacy, copyright, misinformation, and workplace change.',
                'editorial_p2' => 'For students preparing to enter software engineering, networking, and digital industries, understanding AI ethics and labor trends is just as important as writing clean code.',
                'vocab' => [
                    ['term' => 'Algorithmic Bias', 'pos' => 'noun', 'def' => 'Systematic unfairness in AI outputs caused by skewed or unrepresentative historical training data.'],
                    ['term' => 'Deepfake', 'pos' => 'noun', 'def' => 'Synthetic audio, video, or imagery generated by AI to mimic a real person likeness or voice convincingly.'],
                    ['term' => 'Data Privacy', 'pos' => 'noun', 'def' => 'The right and practice of protecting personal information from unauthorized collection, storage, or model training.'],
                    ['term' => 'Reskilling', 'pos' => 'noun', 'def' => 'Learning new technical and analytical capabilities so workers can adapt as job roles evolve.'],
                ],
                'p2' => [
                    'heading' => 'Three Ethical Challenges Every Digital Citizen Should Recognize',
                    'p1' => 'AI systems learn from human-created internet data. When certain languages, cultures, or viewpoints are underrepresented online, models can inherit blind spots known as algorithmic bias.',
                    'p2' => 'At the same time, voice cloning and image synthesis have made online scams harder to spot, while workplace automation is shifting demand away from repetitive clerical routines toward human oversight, cybersecurity, and creative problem framing.',
                    'photo' => 'images/magazine/iss4_c2_cybersecurity.jpg',
                    'photo_alt' => 'Person verifying digital privacy and security settings across smartphone and laptop',
                    'photo_title' => 'Human Oversight Comes First',
                    'photo_caption' => 'Software and network engineers must design verification checks, privacy controls, and human review into digital systems.',
                    'cards_heading' => 'Four Pillars of Responsible AI & Career Readiness',
                    'cards' => [
                        [
                            'tag' => '01 · Data Privacy',
                            'title' => 'Never Paste Sensitive Personal Data',
                            'body' => 'Keep passwords, private API keys, ID numbers, and confidential school records out of public AI chat prompts.',
                            'bg' => 'bg-[#EEF9EB] dark:bg-[#162619] border-[#C6E9BE] dark:border-[#25442B]',
                            'pill' => 'bg-[#14532D] text-white',
                        ],
                        [
                            'tag' => '02 · Media Verification',
                            'title' => 'Spotting Deepfakes and Synthetic Scams',
                            'body' => 'Verify urgent voice notes, viral screenshots, or sensational claims across multiple trusted news organizations before sharing.',
                            'bg' => 'bg-[#EAF3FA] dark:bg-[#142230] border-[#BFE0F5] dark:border-[#243E57]',
                            'pill' => 'bg-[#1E3A8A] text-white',
                        ],
                        [
                            'tag' => '03 · Bias Awareness',
                            'title' => 'Checking Cultural and Local Context',
                            'body' => 'UNESCO notes that global AI training sets skew heavily toward English and Western sources, requiring local review for Indonesian contexts.',
                            'bg' => 'bg-[#ECE4FF] dark:bg-[#231D3A] border-[#D4C4FC] dark:border-[#3D3363]',
                            'pill' => 'bg-[#4422C5] text-white',
                        ],
                        [
                            'tag' => '04 · Human + Technical Skills',
                            'title' => 'Combining English, Coding, and Critical Judgment',
                            'body' => 'Employers value graduates who pair AI literacy and cybersecurity awareness with teamwork, ethics, and clear communication.',
                            'bg' => 'bg-[#FAF0D7] dark:bg-[#2B2314] border-[#EED9A4] dark:border-[#4A3C22]',
                            'pill' => 'bg-[#92400E] text-white',
                        ],
                    ],
                ],
                'p3' => [
                    'heading' => 'Future of Jobs 2025 to 2030: What Global Employers Project',
                    'sub' => 'Verified labor market projections from the World Economic Forum Future of Jobs Report 2025.',
                    'chart_eyebrow' => 'INFOGRAPHIC 01 · WEF FUTURE OF JOBS REPORT 2025',
                    'chart_question' => 'How do global workforce skill & training needs look between 2025 and 2030 according to surveyed employers?',
                    'bars' => [
                        ['label' => 'Core job skills expected to change by 2030', 'value_text' => '39%', 'width' => '39%', 'color' => 'bg-[#6D5CE7]'],
                        ['label' => 'Workers needing training or reskilling by 2030', 'value_text' => '59%', 'width' => '59%', 'color' => 'bg-[#4F46E5]'],
                        ['label' => 'Employers citing AI & info processing as transformative', 'value_text' => '86%', 'width' => '86%', 'color' => 'bg-[#C82E29]'],
                    ],
                    'chart_source' => 'Source: World Economic Forum, Future of Jobs Report 2025 (global survey of employers, 2025 to 2030 outlook).',
                    'stat1_eyebrow' => 'PROJECTED NEW ROLES BY 2030',
                    'stat1_big' => '+170M',
                    'stat1_desc' => 'WEF projects roughly 170 million new jobs created globally alongside 92 million displaced, yielding a net gain of 78 million jobs.',
                    'stat2_eyebrow' => 'TOP GROWING TECH ROLES',
                    'stat2_big' => 'AI & Cyber',
                    'stat2_desc' => 'AI & Machine Learning Specialists, Big Data Analysts, Software Developers, and Cybersecurity Specialists rank among the fastest-growing tech roles.',
                    'steps_eyebrow' => 'INFOGRAPHIC 02 · STUDENT ETHICS CHECKLIST',
                    'steps_title' => 'Four Questions to Ask Before Publishing or Submitting Work',
                    'steps' => [
                        ['s' => 'Check 1', 't' => 'Privacy Safe?', 'd' => 'Did I avoid sharing private personal or school credentials?'],
                        ['s' => 'Check 2', 't' => 'Fact Verified?', 'd' => 'Did I confirm every statistic and quote in a reliable source?'],
                        ['s' => 'Check 3', 't' => 'My Own Voice?', 'd' => 'Did I write and understand the final work myself?'],
                        ['s' => 'Check 4', 't' => 'Honest Credit?', 'd' => 'Did I follow my teacher rules on disclosing AI assistance?'],
                    ],
                ],
                'p4' => [
                    'heading' => 'Rapid AI Innovation vs. Stronger Public Guardrails',
                    'intro' => 'Governments, schools, and software companies debate how strictly generative AI should be regulated as capabilities advance.',
                    'for_title' => 'Opportunities Created by Responsible Adoption',
                    'for_points' => [
                        ['b' => '1. Net New Technical Careers:', 't' => 'Demand is rising for developers, network security engineers, and data specialists who can deploy and secure digital systems.'],
                        ['b' => '2. Faster Scientific & Environmental Analysis:', 't' => 'Machine learning helps researchers model climate patterns, optimize renewable energy grids, and accelerate medical discovery.'],
                        ['b' => '3. Automating Repetitive Clerical Work:', 't' => 'Freeing humans from monotonous data entry allows more focus on problem framing, creativity, and human care.'],
                    ],
                    'against_title' => 'Why Strict Ethical Guardrails Are Necessary',
                    'against_points' => [
                        ['b' => '1. Deepfake Fraud & Misinformation:', 't' => 'Unchecked voice and video synthesis can impersonate public figures or trick families in online scams.'],
                        ['b' => '2. Uncompensated Creative Scraping:', 't' => 'Artists, writers, and journalists raise fair concerns when commercial models train on copyrighted works without consent.'],
                        ['b' => '3. Widening Skill Divides:', 't' => 'Without equitable training and internet access, workers in routine roles risk displacement without a bridge to new careers.'],
                    ],
                    'verdict' => 'The future belongs to builders who pair strong technical competence with honesty, empathy, and ethical responsibility.',
                ],
                'p5' => [
                    'table_heading' => 'Safe vs. Unsafe Digital Habits When Using AI Platforms',
                    'col1' => 'Area',
                    'col2' => 'Risky Digital Habit',
                    'col3' => 'Responsible Practice',
                    'col2_tone' => 'text-[#991B1B] dark:text-[#FCA5A5]',
                    'col3_tone' => 'text-[#14532D] dark:text-[#86EFAC]',
                    'rows' => [
                        ['Credentials', 'Pasting `.env` database passwords or API keys into public chat.', 'Replace secrets with dummy placeholders before asking debugging questions.'],
                        ['Viral Media', 'Sharing dramatic AI-looking photos or audio clips immediately.', 'Check original news sources, metadata, and official statements first.'],
                        ['School Projects', 'Submitting unedited AI text as your own original writing.', 'Ask your teacher policy, draft in your own words, and cite real sources.'],
                    ],
                    'quiz' => [
                        [
                            'q' => '1. In the WEF Future of Jobs Report 2025, roughly what net change in global jobs is projected by 2030 (170M created vs 92M displaced)?',
                            'options' => ['a' => 'Net gain of 78 million jobs', 'b' => 'Zero new jobs anywhere', 'c' => 'Net loss of 500 million jobs'],
                            'correct' => 'a',
                        ],
                        [
                            'q' => '2. What share of workers core skills do surveyed employers expect to change by 2030 in the WEF 2025 report?',
                            'options' => ['a' => '3%', 'b' => '39%', 'c' => '99%'],
                            'correct' => 'b',
                        ],
                        [
                            'q' => '3. What term describes synthetic AI-generated audio or video that imitates a real person?',
                            'options' => ['a' => 'Deepfake', 'b' => 'Firewall', 'c' => 'Spreadsheet'],
                            'correct' => 'a',
                        ],
                        [
                            'q' => '4. What should a developer do before pasting code into a public AI chatbot for debugging?',
                            'options' => ['a' => 'Include real production passwords', 'b' => 'Remove or mask API keys, passwords, and private user data', 'c' => 'Turn off HTTPS'],
                            'correct' => 'b',
                        ],
                    ],
                    'key_summary' => '1. Net gain of 78M jobs, 2. 39%, 3. Deepfake, 4. Remove API keys & private data',
                    'sources' => [
                        'World Economic Forum (2025). The Future of Jobs Report 2025. Geneva: World Economic Forum.',
                        'UNESCO (2023). Guidance for Generative AI in Education and Research. Paris: UNESCO.',
                    ],
                    'award_title' => 'Issue 04 · AI Ethics & Future Jobs',
                    'award_body' => 'For completing all 5 pages and the comprehension quiz of Issue 04: AI Ethics & Future Careers:',
                ],
                'carousel_photos' => [
                    1 => ['img' => 'images/magazine/iss4_c1_diverse_tech.jpg', 'alt' => 'Engineers inspecting modern data and server infrastructure responsibly'],
                    2 => ['img' => 'images/magazine/iss4_c2_cybersecurity.jpg', 'alt' => 'Checking digital privacy and account security across smartphone and laptop'],
                    3 => ['img' => 'images/magazine/iss4_c3_future_careers.jpg', 'alt' => 'Automation and software engineer working inside a high-tech robotics facility'],
                    4 => ['img' => 'images/magazine/iss4_c4_tech_debate.jpg', 'alt' => 'Audience gathered for a public technology policy and ethics forum'],
                    5 => ['img' => 'images/magazine/iss4_c5_digital_safety.jpg', 'alt' => 'Carefully reviewing digital outputs and safe practices on a laptop screen'],
                ],
            ],
        ];
    }

    /**
     * Resolve an issue by slug, defaulting cleanly to Issue 01.
     *
     * @return array<string, mixed>
     */
    public static function findOrDefault(?string $slug): array
    {
        $all = self::all();

        if ($slug && isset($all[$slug])) {
            return $all[$slug];
        }

        return $all['ai-foundations'];
    }

    /**
     * Build an issue URL that works identically in Laravel routes and static subpath exports (e.g. GitHub Pages).
     */
    public static function issueUrl(string $slug, ?string $locale = null): string
    {
        if (! config('app.static_export')) {
            return $slug === 'ai-foundations' ? route('home') : route('magazine.issue', $slug);
        }

        $useLocale = $locale ?? app()->getLocale();
        $base = rtrim((string) config('app.static_base', ''), '/');
        $prefix = $base.($useLocale === 'id' ? '/id' : '');

        if ($slug === 'ai-foundations') {
            return ($prefix !== '' ? $prefix : '').'/';
        }

        return $prefix.'/magazine/'.$slug.'/';
    }
}
