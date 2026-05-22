import { Editor } from '@tiptap/core'
import StarterKit from '@tiptap/starter-kit'
import Placeholder from '@tiptap/extension-placeholder'
import Link from '@tiptap/extension-link'
import Image from '@tiptap/extension-image'
import CharacterCount from '@tiptap/extension-character-count'
import CodeBlockLowlight from '@tiptap/extension-code-block-lowlight'
import { common, createLowlight } from 'lowlight'

const lowlight = createLowlight(common)

/**
 * Alpine.js data function for the TipTap article editor.
 * Usage: x-data="articleEditor(initialContent)"
 *
 * IMPORTANT: the TipTap Editor instance is stored in a closure variable
 * (NOT as a reactive Alpine data property). Alpine v3 wraps every property in
 * a Proxy for reactivity, which breaks TipTap's internal method dispatch.
 * Keeping the editor outside Alpine's scope avoids this entirely.
 */
window.articleEditor = function (initialContent = '') {
    // Closure-scoped — never touched by Alpine's reactivity system
    let tiptap = null

    return {
        // Reactive state Alpine IS allowed to observe
        content:   initialContent,
        wordCount: 0,
        readTime:  0,
        // Bumped on every TipTap update/selectionUpdate so that
        // :class="isActive(...)" bindings re-evaluate correctly
        tick: 0,

        init () {
            // Guard: Alpine v3 auto-calls init() AND x-init may call it too
            if (tiptap) return

            const self = this

            tiptap = new Editor({
                element: this.$refs.editorEl,
                extensions: [
                    StarterKit.configure({
                        codeBlock: false,            // replaced by lowlight version
                        heading: { levels: [1, 2, 3] },
                    }),
                    Placeholder.configure({
                        showOnlyCurrent: true,
                        placeholder: ({ node }) =>
                            node.type.name === 'heading'
                                ? 'Heading…'
                                : 'Write something brilliant…',
                    }),
                    Link.configure({ openOnClick: false, autolink: true }),
                    Image.configure({ inline: false }),
                    CharacterCount,
                    CodeBlockLowlight.configure({ lowlight }),
                ],
                content: initialContent || '',

                onUpdate ({ editor }) {
                    const html  = editor.getHTML()
                    self.content = html

                    // Keep the hidden <textarea> (submitted with the form) in sync
                    const input = document.getElementById('content-input')
                    if (input) input.value = html

                    // Word count & read time
                    const text  = editor.getText()
                    const words = text.trim() ? text.trim().split(/\s+/).length : 0
                    self.wordCount = words
                    self.readTime  = Math.max(1, Math.ceil(words / 200))

                    self.tick++   // nudge Alpine so :class re-evaluates
                },

                onSelectionUpdate () {
                    self.tick++   // cursor moved — toolbar active-states may change
                },
            })
        },

        destroy () {
            tiptap?.destroy()
            tiptap = null
        },

        // ── Toolbar helpers ───────────────────────────────────────────────
        // Call chain() to get a focused command chain; optional-chain the
        // result so everything is a silent no-op while the editor is absent.

        chain ()             { return tiptap?.chain().focus() },
        toggleBold ()        { this.chain()?.toggleBold().run() },
        toggleItalic ()      { this.chain()?.toggleItalic().run() },
        toggleStrike ()      { this.chain()?.toggleStrike().run() },
        toggleCode ()        { this.chain()?.toggleCode().run() },
        toggleCodeBlock ()   { this.chain()?.toggleCodeBlock().run() },
        toggleBulletList ()  { this.chain()?.toggleBulletList().run() },
        toggleOrderedList () { this.chain()?.toggleOrderedList().run() },
        toggleBlockquote ()  { this.chain()?.toggleBlockquote().run() },
        setHeading (level)   { this.chain()?.toggleHeading({ level }).run() },
        undo ()              { this.chain()?.undo().run() },
        redo ()              { this.chain()?.redo().run() },

        // ── isActive — reads tick so Alpine re-renders :class bindings ────
        isActive (type, opts = {}) {
            // eslint-disable-next-line no-unused-expressions
            this.tick   // reactive dependency — do NOT remove
            return tiptap?.isActive(type, opts) ?? false
        },

        setLink () {
            if (!tiptap) return
            const url = window.prompt('URL')
            if (url) tiptap.chain().focus().setLink({ href: url }).run()
            else     tiptap.chain().focus().unsetLink().run()
        },
    }
}
