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
 */
window.articleEditor = function (initialContent = '') {
    return {
        editor: null,
        content: initialContent,
        wordCount: 0,
        readTime: 0,

        init() {
            const self = this

            this.editor = new Editor({
                element: this.$refs.editorEl,
                extensions: [
                    StarterKit.configure({
                        codeBlock: false, // replaced by lowlight version
                        heading: { levels: [1, 2, 3] },
                    }),
                    Placeholder.configure({
                        placeholder: ({ node }) => {
                            if (node.type.name === 'heading') return 'Heading…'
                            return 'Write something brilliant…'
                        },
                    }),
                    Link.configure({ openOnClick: false, autolink: true }),
                    Image.configure({ inline: false }),
                    CharacterCount,
                    CodeBlockLowlight.configure({ lowlight }),
                ],
                content: initialContent || '',
                onUpdate({ editor }) {
                    const html = editor.getHTML()
                    self.content = html

                    // Update hidden input
                    const input = document.getElementById('content-input')
                    if (input) input.value = html

                    // Word / read time
                    const text  = editor.getText()
                    const words = text.trim() ? text.trim().split(/\s+/).length : 0
                    self.wordCount = words
                    self.readTime  = Math.max(1, Math.ceil(words / 200))
                },
            })
        },

        destroy() {
            this.editor?.destroy()
        },

        // Toolbar commands
        toggleBold()        { this.editor.chain().focus().toggleBold().run() },
        toggleItalic()      { this.editor.chain().focus().toggleItalic().run() },
        toggleStrike()      { this.editor.chain().focus().toggleStrike().run() },
        toggleCode()        { this.editor.chain().focus().toggleCode().run() },
        toggleCodeBlock()   { this.editor.chain().focus().toggleCodeBlock().run() },
        toggleBulletList()  { this.editor.chain().focus().toggleBulletList().run() },
        toggleOrderedList() { this.editor.chain().focus().toggleOrderedList().run() },
        toggleBlockquote()  { this.editor.chain().focus().toggleBlockquote().run() },
        setHeading(level)   { this.editor.chain().focus().toggleHeading({ level }).run() },
        undo()              { this.editor.chain().focus().undo().run() },
        redo()              { this.editor.chain().focus().redo().run() },

        isActive(type, opts = {}) {
            return this.editor?.isActive(type, opts) ?? false
        },

        setLink() {
            const url = window.prompt('URL')
            if (url) {
                this.editor.chain().focus().setLink({ href: url }).run()
            } else {
                this.editor.chain().focus().unsetLink().run()
            }
        },
    }
}
