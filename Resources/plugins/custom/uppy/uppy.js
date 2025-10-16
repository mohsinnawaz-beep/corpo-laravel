// Uppy - Uppy fetches files locally and from remote places like Dropbox or Instagram: https://uppy.io/

import Uppy from '@uppy/core';
import Dashboard from '@uppy/dashboard';
import ProgressBar from '@uppy/progress-bar';
import Tus from '@uppy/tus';
import XHRUpload from '@uppy/xhr-upload';
import StatusBar from '@uppy/status-bar';
import Informer from '@uppy/informer';
import DragDrop from '@uppy/drag-drop';
import FileInput from '@uppy/file-input';
import Webcam from '@uppy/webcam';

// Import required CSS for Uppy and its plugins


window.Uppy = Uppy;
window.Dashboard = Dashboard;
window.ProgressBar = ProgressBar;
window.StatusBar = StatusBar;
window.Tus = Tus;
window.XHRUpload = XHRUpload;
window.DragDrop = DragDrop;
window.Informer = Informer;
window.FileInput = FileInput;
window.Webcam = Webcam;

require('./uppy.scss');
