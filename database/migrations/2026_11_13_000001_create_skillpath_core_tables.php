<?php
// V3.0.0 M0 — migrasi tabel inti SkillPath (diterjemahkan dari skema V2.6.6 terverifikasi)
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Master data — urutan anti-FK
        Schema::create('profession_categories', function (Blueprint $t) {
            $t->unsignedInteger('category_id')->autoIncrement();
            $t->string('name', 100)->unique();
            $t->text('description')->nullable();
        });

        Schema::create('professions', function (Blueprint $t) {
            $t->unsignedInteger('profession_id')->autoIncrement();
            $t->unsignedInteger('category_id');
            $t->string('title', 120);
            $t->text('description');
            $t->string('onet_code', 30)->nullable()->unique();
            $t->string('source', 100)->default('O*NET');
            $t->date('last_updated')->nullable();
            $t->timestamps();
            $t->foreign('category_id')->references('category_id')->on('profession_categories')
              ->onUpdate('cascade')->onDelete('restrict');
        });

        Schema::create('skills', function (Blueprint $t) {
            $t->unsignedInteger('skill_id')->autoIncrement();
            $t->string('name', 120)->unique();
            $t->text('description')->nullable();
            $t->string('onet_code', 30)->nullable()->unique();
        });

        Schema::create('profession_skills', function (Blueprint $t) {
            $t->unsignedInteger('profession_id');
            $t->unsignedInteger('skill_id');
            $t->boolean('is_core')->default(1);
            $t->primary(['profession_id', 'skill_id']);
            $t->foreign('profession_id')->references('profession_id')->on('professions')
              ->onUpdate('cascade')->onDelete('cascade');
            $t->foreign('skill_id')->references('skill_id')->on('skills')
              ->onUpdate('cascade')->onDelete('restrict');
        });

        Schema::create('activities', function (Blueprint $t) {
            $t->unsignedInteger('activity_id')->autoIncrement();
            $t->string('name', 160)->unique();
            $t->text('description')->nullable();
        });

        Schema::create('activity_skill_mapping', function (Blueprint $t) {
            $t->unsignedInteger('activity_id');
            $t->unsignedInteger('skill_id');
            $t->primary(['activity_id', 'skill_id']);
            $t->foreign('activity_id')->references('activity_id')->on('activities')
              ->onUpdate('cascade')->onDelete('cascade');
            $t->foreign('skill_id')->references('skill_id')->on('skills')
              ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('tools', function (Blueprint $t) {
            $t->unsignedInteger('tool_id')->autoIncrement();
            $t->string('name', 120)->unique();
            $t->text('description')->nullable();
        });

        Schema::create('experiences', function (Blueprint $t) {
            $t->unsignedInteger('experience_id')->autoIncrement();
            $t->unsignedBigInteger('user_id');
            $t->string('title', 160);
            $t->text('description')->nullable();
            $t->string('experience_type', 80);
            $t->string('institution', 160);
            $t->date('start_date')->nullable();
            $t->date('end_date')->nullable();
            $t->string('project_url', 500)->nullable();
            $t->timestamps();
            $t->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('experience_activities', function (Blueprint $t) {
            $t->unsignedInteger('experience_id');
            $t->unsignedInteger('activity_id');
            $t->primary(['experience_id', 'activity_id']);
            $t->foreign('experience_id')->references('experience_id')->on('experiences')
              ->onUpdate('cascade')->onDelete('cascade');
            $t->foreign('activity_id')->references('activity_id')->on('activities')
              ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('experience_tools', function (Blueprint $t) {
            $t->unsignedInteger('experience_id');
            $t->unsignedInteger('tool_id');
            $t->primary(['experience_id', 'tool_id']);
            $t->foreign('experience_id')->references('experience_id')->on('experiences')
              ->onUpdate('cascade')->onDelete('cascade');
            $t->foreign('tool_id')->references('tool_id')->on('tools')
              ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('user_selected_professions', function (Blueprint $t) {
            $t->unsignedInteger('selection_id')->autoIncrement();
            $t->unsignedBigInteger('user_id');
            $t->unsignedInteger('profession_id');
            $t->timestamp('selected_at')->nullable();
            $t->boolean('is_active')->default(1);
            $t->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $t->foreign('profession_id')->references('profession_id')->on('professions')
              ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('reflections', function (Blueprint $t) {
            $t->unsignedInteger('reflection_id')->autoIncrement();
            $t->unsignedBigInteger('user_id');
            $t->unsignedInteger('profession_id');
            $t->string('title', 160);
            $t->text('content');
            $t->text('development_note')->nullable();
            $t->timestamps();
            $t->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $t->foreign('profession_id')->references('profession_id')->on('professions')
              ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('reference_resources', function (Blueprint $t) {
            $t->unsignedInteger('resource_id')->autoIncrement();
            $t->unsignedInteger('profession_id');
            $t->string('title', 180);
            $t->string('type', 100);
            $t->text('description')->nullable();
            $t->string('url', 500);
            $t->string('source', 120)->nullable();
            $t->timestamp('created_at')->nullable()->useCurrent();
            $t->foreign('profession_id')->references('profession_id')->on('professions')
              ->onUpdate('cascade')->onDelete('cascade');
        });

        // Learning & Assessment V2.6
        Schema::create('assessment_professions', function (Blueprint $t) {
            $t->unsignedInteger('profession_id')->primary();
            $t->boolean('is_active')->default(1);
            $t->string('curriculum_provider', 120)->default('IBM SkillsBuild');
            $t->string('curriculum_url', 400)->nullable();
        });

        Schema::create('assessment_competencies', function (Blueprint $t) {
            $t->string('competency_code', 8)->primary();
            $t->unsignedInteger('profession_id');
            $t->string('title', 150);
            $t->unsignedTinyInteger('sort_order')->default(0);
            $t->foreign('profession_id')->references('profession_id')->on('assessment_professions')
              ->onUpdate('cascade')->onDelete('restrict');
        });

        Schema::create('assessment_lessons', function (Blueprint $t) {
            $t->string('lesson_code', 16)->primary();
            $t->string('competency_code', 8);
            $t->unsignedTinyInteger('sequence_no');
            $t->string('title', 150);
            $t->text('overview');
            $t->text('worked_example');
            $t->text('practice_prompt');
            $t->text('practice_guidance');
            $t->timestamps();
            $t->foreign('competency_code')->references('competency_code')->on('assessment_competencies')
              ->onUpdate('cascade')->onDelete('restrict');
        });

        Schema::create('assessment_lesson_guides', function (Blueprint $t) {
            $t->string('lesson_code', 16)->primary();
            $t->text('learning_target');
            $t->text('guided_activity');
            $t->text('common_mistake');
            $t->text('quick_check');
            $t->text('quick_answer');
            $t->string('authoring_note', 180)->default('Naskah orisinal SkillPath; acuan topik IBM SkillsBuild');
            $t->timestamp('created_at')->nullable()->useCurrent();
            $t->foreign('lesson_code')->references('lesson_code')->on('assessment_lessons')
              ->onUpdate('cascade')->onDelete('restrict');
        });

        Schema::create('assessment_source_register', function (Blueprint $t) {
            $t->string('competency_code', 8)->primary();
            $t->text('catalog_course_titles');
            $t->string('public_catalog_url', 400);
            $t->text('reference_scope');
            $t->string('verification_level', 100);
            $t->date('verified_on');
            $t->foreign('competency_code')->references('competency_code')->on('assessment_competencies')
              ->onUpdate('cascade')->onDelete('restrict');
        });

        Schema::create('assessment_questions', function (Blueprint $t) {
            $t->string('question_code', 20)->primary();
            $t->string('competency_code', 8);
            $t->enum('package', ['A', 'B']);
            $t->string('question_type', 40)->default('multiple_choice');
            $t->string('indicator', 250);
            $t->unsignedTinyInteger('points');
            $t->text('stem');
            $t->text('option_a');
            $t->text('option_b');
            $t->text('option_c');
            $t->text('option_d');
            $t->enum('correct_option', ['A', 'B', 'C', 'D']);
            $t->text('explanation')->nullable();
            $t->string('reference_url', 400)->nullable();
            $t->enum('status', ['draft', 'approved'])->default('draft');
            $t->foreign('competency_code')->references('competency_code')->on('assessment_competencies')
              ->onUpdate('cascade')->onDelete('restrict');
        });

        Schema::create('assessment_attempts', function (Blueprint $t) {
            $t->id('attempt_id');
            $t->unsignedBigInteger('user_id')->index();
            $t->unsignedInteger('profession_id')->index();
            $t->enum('package', ['A', 'B']);
            $t->enum('status', ['started', 'submitted'])->default('started');
            $t->dateTime('started_at')->useCurrent();
            $t->dateTime('submitted_at')->nullable();
            $t->decimal('earned_points', 10, 2)->nullable();
            $t->decimal('available_points', 10, 2)->nullable();
            $t->decimal('score', 5, 2)->nullable();
            $t->unique(['user_id', 'profession_id', 'package'], 'uq_attempt_user_prof_package');
            $t->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $t->foreign('profession_id')->references('profession_id')->on('assessment_professions')
              ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('assessment_attempt_items', function (Blueprint $t) {
            $t->unsignedBigInteger('attempt_id');
            $t->string('question_code', 20);
            $t->unsignedSmallInteger('display_order');
            $t->string('competency_code', 8);
            $t->enum('correct_option_snapshot', ['A', 'B', 'C', 'D']);
            $t->unsignedTinyInteger('points_max');
            $t->enum('chosen_option', ['A', 'B', 'C', 'D'])->nullable();
            $t->boolean('is_correct')->default(0);
            $t->unsignedTinyInteger('points_awarded')->default(0);
            $t->primary(['attempt_id', 'question_code']);
            $t->foreign('attempt_id')->references('attempt_id')->on('assessment_attempts')
              ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('assessment_assignments', function (Blueprint $t) {
            $t->unsignedInteger('assignment_id')->autoIncrement();
            $t->unsignedBigInteger('user_id');
            $t->unsignedBigInteger('attempt_id');
            $t->string('competency_code', 8);
            $t->string('lesson_code', 16);
            $t->enum('recommendation_type', ['dasar', 'penguatan', 'lanjutan']);
            $t->unsignedTinyInteger('priority_rank');
            $t->decimal('source_score', 5, 2);
            $t->dateTime('assigned_at')->useCurrent();
            $t->enum('status', ['assigned', 'completed'])->default('assigned');
            $t->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $t->foreign('attempt_id')->references('attempt_id')->on('assessment_attempts')
              ->onUpdate('cascade')->onDelete('cascade');
            $t->foreign('competency_code')->references('competency_code')->on('assessment_competencies')
              ->onUpdate('cascade')->onDelete('restrict');
            $t->foreign('lesson_code')->references('lesson_code')->on('assessment_lessons')
              ->onUpdate('cascade')->onDelete('restrict');
        });

        Schema::create('assessment_lesson_progress', function (Blueprint $t) {
            $t->unsignedBigInteger('user_id');
            $t->string('lesson_code', 16);
            $t->dateTime('completed_at')->nullable()->useCurrent();
            $t->primary(['user_id', 'lesson_code']);
            $t->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $t->foreign('lesson_code')->references('lesson_code')->on('assessment_lessons')
              ->onUpdate('cascade')->onDelete('restrict');
        });

        // Gamifikasi & fitur pendukung V2.4–V2.5
        Schema::create('achievements', function (Blueprint $t) {
            $t->unsignedInteger('achievement_id')->autoIncrement();
            $t->string('code', 40)->unique();
            $t->string('title', 100);
            $t->string('description', 255);
            $t->string('category', 30)->nullable();
            $t->string('icon', 50)->nullable();
            $t->boolean('is_active')->default(1);
            $t->timestamp('created_at')->nullable()->useCurrent();
        });

        Schema::create('user_achievements', function (Blueprint $t) {
            $t->unsignedBigInteger('user_id');
            $t->unsignedInteger('achievement_id');
            $t->timestamp('earned_at')->nullable()->useCurrent();
            $t->primary(['user_id', 'achievement_id']);
            $t->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $t->foreign('achievement_id')->references('achievement_id')->on('achievements')
              ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('bookmarked_professions', function (Blueprint $t) {
            $t->unsignedBigInteger('user_id');
            $t->unsignedInteger('profession_id');
            $t->timestamp('bookmarked_at')->nullable()->useCurrent();
            $t->primary(['user_id', 'profession_id']);
            $t->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $t->foreign('profession_id')->references('profession_id')->on('professions')
              ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('development_plans', function (Blueprint $t) {
            $t->unsignedInteger('plan_id')->autoIncrement();
            $t->unsignedBigInteger('user_id');
            $t->unsignedInteger('profession_id');
            $t->unsignedInteger('skill_id');
            $t->string('title', 160);
            $t->text('action_note')->nullable();
            $t->date('target_date')->nullable();
            $t->timestamps();
            $t->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('user_activity_events', function (Blueprint $t) {
            $t->unsignedInteger('event_id')->autoIncrement();
            $t->unsignedBigInteger('user_id');
            $t->string('event_type', 50);
            $t->string('subject_type', 50)->nullable();
            $t->unsignedInteger('subject_id')->nullable();
            $t->timestamp('occurred_at')->nullable()->useCurrent();
            $t->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('user_notifications', function (Blueprint $t) {
            $t->unsignedInteger('notification_id')->autoIncrement();
            $t->unsignedBigInteger('user_id');
            $t->string('type', 40);
            $t->string('title', 150);
            $t->text('body')->nullable();
            $t->boolean('is_read')->default(0);
            $t->timestamp('created_at')->nullable()->useCurrent();
            $t->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('user_onboarding', function (Blueprint $t) {
            $t->unsignedBigInteger('user_id')->primary();
            $t->enum('status', ['not_started', 'in_progress', 'completed', 'skipped'])->default('not_started');
            $t->unsignedTinyInteger('current_step')->default(0);
            $t->dateTime('started_at')->nullable();
            $t->dateTime('completed_at')->nullable();
            $t->dateTime('dismissed_at')->nullable();
            $t->dateTime('last_seen_at')->nullable();
            $t->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('profession_skill_sources', function (Blueprint $t) {
            $t->unsignedInteger('source_id')->autoIncrement();
            $t->unsignedInteger('profession_id');
            $t->unsignedInteger('skill_id');
            $t->string('source_note', 180)->nullable();
            $t->primary(['source_id']);
            $t->foreign('profession_id')->references('profession_id')->on('professions')
              ->onUpdate('cascade')->onDelete('cascade');
            $t->foreign('skill_id')->references('skill_id')->on('skills')
              ->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::create('resource_skills', function (Blueprint $t) {
            $t->unsignedInteger('resource_id');
            $t->unsignedInteger('skill_id');
            $t->primary(['resource_id', 'skill_id']);
            $t->foreign('resource_id')->references('resource_id')->on('reference_resources')
              ->onUpdate('cascade')->onDelete('cascade');
            $t->foreign('skill_id')->references('skill_id')->on('skills')
              ->onUpdate('cascade')->onDelete('cascade');
        });

        // Placeholder AI chatbot (M6) — struktur disiapkan sekarang
        Schema::create('chat_logs', function (Blueprint $t) {
            $t->id('log_id');
            $t->unsignedBigInteger('user_id')->index();
            $t->enum('role', ['user', 'assistant']);
            $t->text('message');
            $t->timestamp('created_at')->nullable()->useCurrent();
            $t->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        $tables = ['chat_logs', 'resource_skills', 'profession_skill_sources', 'user_onboarding',
            'user_notifications', 'user_activity_events', 'development_plans', 'bookmarked_professions',
            'user_achievements', 'achievements', 'assessment_lesson_progress', 'assessment_assignments',
            'assessment_attempt_items', 'assessment_attempts', 'assessment_questions',
            'assessment_source_register', 'assessment_lesson_guides', 'assessment_lessons',
            'assessment_competencies', 'assessment_professions', 'reference_resources', 'reflections',
            'user_selected_professions', 'experience_tools', 'experience_activities', 'experiences',
            'tools', 'activity_skill_mapping', 'activities', 'profession_skills', 'skills',
            'professions', 'profession_categories'];
        Schema::disableForeignKeyConstraints();
        foreach ($tables as $t) Schema::dropIfExists($t);
        Schema::enableForeignKeyConstraints();
    }
};
