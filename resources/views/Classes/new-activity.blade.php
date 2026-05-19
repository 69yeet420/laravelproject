<x-layout title="New Activity">
    <x-slot:aside>
        <div class="h-16 flex items-center px-6 border-b border-primary/10">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <x-icons name="lightning" class="w-5 h-5 text-white" />
                </div>
                <span class="text-lg font-semibold text-primary">Faculty</span>
            </div>
        </div>

        @php
            $classId = $schoolClass->id ?? request()->query('class_id');
            $classQuery = $classId ? ['class_id' => $classId] : [];
        @endphp

        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <x-nav-link href="{{ route('faculty.dashboard') }}" icon="home">Home</x-nav-link>
            <x-nav-link href="{{ route('classes.index', $classQuery) }}" icon="feed">Class Feed</x-nav-link>
            <x-nav-link href="{{ route('classes.files', $classQuery) }}" icon="activity">Class files</x-nav-link>
            <x-nav-link href="{{ route('classes.assigned-activity', $classQuery) }}" icon="folder">Assigned
                Activities</x-nav-link>
            <x-nav-link href="{{ route('classes.students', $classQuery) }}" icon="users">Students</x-nav-link>
            <x-nav-link href="{{ route('classes.attendance', ['schoolClass' => $classId]) }}" icon="attendance">
                Attendance
            </x-nav-link>

            <x-nav-link href="{{ route('teacher.grades.show', $classId) }}" icon="chart-bar">
                Grades
            </x-nav-link>
            <x-nav-link href="{{ route('faculty.dashboard') }}" icon="calendar">Class Calendar</x-nav-link>

        </nav>

        <div class="p-4 border-t border-primary/10">
            <a href="#"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-primary/70 hover:bg-primary/5 hover:text-primary">
                <x-icons name="cog" class="w-5 h-5" />
                <span class="font-medium">Settings</span>
            </a>
        </div>
    </x-slot:aside>

    @php
        $classSection = $classSection ?? 'TBA';
    @endphp

    <div class="bg-gray-100 w-full px-6 py-4 shadow-sm">
        <h1 class="text-lg font-semibold text-primary flex flex-wrap items-center gap-x-1 gap-y-1">
            <a href="{{ route('faculty.classes') }}" class="hover:text-accent transition-colors">Classes</a>
            <span class="text-accent">/</span>
            <span class="text-accent/70">{{ $classSection }}</span>
            <span class="text-accent">/</span>
            <a href="{{ route('classes.assigned-activity', $classQuery) }}"
                class="text-accent/70 hover:text-accent transition-colors">
                Assigned activities
            </a>
            <span class="text-accent">/</span>
            <span class="text-accent/70 font-medium">Create activity</span>
        </h1>
        <p class="mt-1 text-sm text-accent/60">Build a quiz or exam with multiple-choice, fill in the blank, true/false,
            and essay questions.</p>
    </div>

    <div class="px-6 py-6">
        <form method="POST" action="{{ route('classes.new-activity.store') }}" class="space-y-6">
            @csrf

            <input type="hidden" name="class_id" value="{{ $schoolClass->id ?? request()->query('class_id') }}">

            <section class="bg-white border border-secondary rounded-xl shadow-lg p-5 space-y-4">
                <h2 class="text-lg font-semibold text-primary">Activity details</h2>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div>
                        <label for="activity_title"
                            class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Title</label>
                        <input id="activity_title" type="text" name="title" required
                            placeholder="Midterm Exam - Database Systems"
                            class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm placeholder:text-primary/35">
                    </div>

                    <div>
                        <label for="activity_type"
                            class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Activity
                            type</label>
                        <select id="activity_type" name="activity_type"
                            class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm">
                            <option value="quiz">Quiz</option>
                            <option value="exam">Exam</option>
                        </select>
                    </div>

                    <div>
                        <label for="instructions"
                            class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Instructions</label>
                        <textarea id="instructions" name="instructions" rows="5" placeholder="Write instructions for your students..."
                            class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm placeholder:text-primary/35 resize-y"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="duration_minutes"
                                class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Duration
                                (minutes)</label>
                            <input id="duration_minutes" type="number" min="1" name="duration_minutes"
                                value="30"
                                class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm">
                        </div>
                        <div>
                            <label for="passing_score"
                                class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Passing
                                score (%)</label>
                            <input id="passing_score" type="number" min="0" max="100" name="passing_score"
                                value="75"
                                class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">
                                Starts at
                            </label>
                            <input type="datetime-local" name="starts_at"
                                class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">
                                Ends at
                            </label>
                            <input type="datetime-local" name="ends_at"
                                class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm">
                        </div>

                        <div>
                            <label for="total_points"
                                class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Total
                                Points</label>
                            <input id="total_points" type="number" min="0" max="100"
                                name="total_points" value="60"
                                class="w-full bg-gray-50 border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm">
                        </div>
                    </div>


                </div>
            </section>

            <section class="bg-white border border-secondary rounded-xl shadow-lg p-5 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-lg font-semibold text-primary">Questions</h2>
                    <button id="add-question" type="button"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-white hover:bg-primary/85 transition-colors text-sm">
                        <x-icons name="plus" class="w-4 h-4" />
                        Add question
                    </button>
                </div>

                <p class="text-sm text-primary/60">Choose any mix of question types. At least one question is required
                    before publishing.</p>

                <div id="questions-container" class="space-y-4"></div>
            </section>

            <div class="flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('classes.assigned-activity', $classQuery) }}"
                    class="px-4 py-2 rounded-lg border border-secondary text-primary hover:bg-secondary/30 transition-colors text-sm font-medium">
                    Cancel
                </a>
                <button type="submit"
                    class="px-5 py-2 rounded-lg bg-primary text-white hover:bg-primary/85 transition-colors text-sm font-medium shadow-sm">
                    Save activity
                </button>
            </div>
        </form>
    </div>

    <template id="question-template">
        <article class="question-card border border-secondary rounded-xl p-4 bg-secondary/10 space-y-4"
            data-question-index="">
            <div class="flex flex-wrap gap-3 items-center justify-between">
                <h3 class="text-base font-semibold text-primary">Question <span data-question-label></span></h3>
                <button type="button"
                    class="remove-question inline-flex items-center gap-1 px-3 py-1.5 text-xs rounded-lg border border-red-200 text-red-600 hover:bg-red-50">
                    <x-icons name="trash" class="w-4 h-4" />
                    Remove
                </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
                <div class="lg:col-span-3">
                    <label class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Question
                        text</label>
                    <textarea rows="2"
                        class="question-text w-full bg-white border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm resize-y"
                        required></textarea>
                </div>
                <div>
                    <label
                        class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Type</label>
                    <select
                        class="question-type w-full bg-white border border-gray-200 text-primary py-2.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm">
                        <option value="multiple_choice">Multiple Choice</option>
                        <option value="fill_blank">Fill in the Blank</option>
                        <option value="true_false">True or False</option>
                        <option value="essay">Essay</option>
                    </select>
                </div>
            </div>

            <div class="question-options"></div>
        </article>
    </template>

    <script>
        (() => {
            const questionContainer = document.getElementById('questions-container');
            const template = document.getElementById('question-template');
            const addQuestionButton = document.getElementById('add-question');

            const optionTemplates = {
                multiple_choice: (index) => `
            <div class="space-y-3">
                <p class="text-xs font-semibold text-primary/70 uppercase tracking-wide">Choices</p>
                ${['A', 'B', 'C', 'D'].map((label, choiceIndex) => `
                                                <div class="flex items-center gap-3">
                                                    <span class="w-6 text-sm font-semibold text-primary/70">${label}.</span>
                                                    <input type="text" name="questions[${index}][choices][${choiceIndex}]" required
                                                        placeholder="Choice ${label}"
                                                        class="flex-1 bg-white border border-gray-200 text-primary py-2 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm">
                                                </div>
                                            `).join('')}
                <div>
                    <label class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Correct answer</label>
                    <select name="questions[${index}][correct_answer]"
                        class="w-full sm:w-60 bg-white border border-gray-200 text-primary py-2 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm">
                        <option value="0">Choice A</option>
                        <option value="1">Choice B</option>
                        <option value="2">Choice C</option>
                        <option value="3">Choice D</option>
                    </select>
                </div>
            </div>
        `,
                fill_blank: (index) => `
            <div>
                <label class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Expected answer</label>
                <input type="text" name="questions[${index}][correct_answer]" required
                    placeholder="Type the expected fill-in answer"
                    class="w-full bg-white border border-gray-200 text-primary py-2 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent/40 text-sm">
            </div>
        `,
                true_false: (index) => `
            <div>
                <label class="block text-xs font-semibold text-primary/70 uppercase tracking-wide mb-1.5">Correct answer</label>
                <div class="flex gap-4">
                    <label class="inline-flex items-center gap-2 text-sm text-primary">
                        <input type="radio" name="questions[${index}][correct_answer]" value="true" checked>
                        True
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm text-primary">
                        <input type="radio" name="questions[${index}][correct_answer]" value="false">
                        False
                    </label>
                </div>
            </div>
        `,
                essay: () => `
            <div class="rounded-lg border border-dashed border-gray-300 bg-white px-3 py-2.5 text-sm text-primary/70">
                Essay questions are manually checked by the teacher. Students will get a text area to write their answer.
            </div>
        `
            };

            // Only re-indexes existing input names without rebuilding the HTML
            const reindexOptions = (card, index) => {
                card.querySelectorAll('[name]').forEach(el => {
                    el.name = el.name.replace(/questions\[\d+\]/, `questions[${index}]`);
                });
            };

            const updateQuestionLabels = () => {
                questionContainer.querySelectorAll('.question-card').forEach((card, i) => {
                    card.dataset.questionIndex = i;
                    card.querySelector('[data-question-label]').textContent = i + 1;
                    card.querySelector('.question-text').name = `questions[${i}][question]`;
                    card.querySelector('.question-type').name = `questions[${i}][type]`;
                    reindexOptions(card, i); // ✅ only renames, never rebuilds
                });
            };

            const renderOptions = (card, type, index) => {
                card.querySelector('.question-options').innerHTML = optionTemplates[type](index);
            };

            const createQuestionCard = () => {
                const fragment = template.content.cloneNode(true);
                const card = fragment.querySelector('.question-card');

                card.querySelector('.remove-question').addEventListener('click', () => {
                    card.remove();
                    updateQuestionLabels();
                });

                card.querySelector('.question-type').addEventListener('change', (event) => {
                    const currentIndex = [...questionContainer.querySelectorAll('.question-card')].indexOf(
                        card);
                    renderOptions(card, event.target.value, currentIndex); // only rebuilds the changed card
                });

                questionContainer.appendChild(fragment);

                // Render options for the new card only
                const newIndex = questionContainer.querySelectorAll('.question-card').length - 1;
                renderOptions(card, card.querySelector('.question-type').value, newIndex);

                updateQuestionLabels();
            };

            addQuestionButton.addEventListener('click', createQuestionCard);
            createQuestionCard();
        })();
    </script>
</x-layout>
